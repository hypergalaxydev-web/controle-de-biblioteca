<?php

class ItemRetiradaCardList extends TPage
{
    private $form; // form
    public $cardView; // listing
    private $pageNavigation;
    private $loaded;
    private $filter_criteria;
    private static $database = 'biblioteca';
    private static $activeRecord = 'ItemRetirada';
    private static $primaryKey = 'id';
    private static $formName = 'form_ItemRetiradaCardList';
    private $showMethods = ['onReload', 'onSearch'];

    /**
     * Class constructor
     * Creates the page, the form and the listing
     */
    public function __construct($param = null)
    {
        parent::__construct();
        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);

        // define the form title
        $this->form->setFormTitle("Devolver");

        $criteria_retirada_usuario_id = new TCriteria();
        $criteria_item_id = new TCriteria();

        $retirada_usuario_id = new TDBUniqueSearch('retirada_usuario_id', 'biblioteca', 'Usuario', 'id', 'nome','nome asc' , $criteria_retirada_usuario_id );
        $item_id = new TDBUniqueSearch('item_id', 'biblioteca', 'Item', 'id', 'barcode','id asc' , $criteria_item_id );

        $retirada_usuario_id->setFilterColumns(["email","login","nome"]);
        $item_id->setSize('100%');
        $retirada_usuario_id->setSize('100%');

        $item_id->setMinLength(2);
        $retirada_usuario_id->setMinLength(2);

        $retirada_usuario_id->setMask('{nome}');
        $item_id->setMask('{livro->titulo} ({barcode})');

        $item_id->setFilterColumns(["barcode", "(SELECT titulo FROM livro WHERE livro.id = livro_id)"]);

        $row1 = $this->form->addFields([new TLabel("Membro:", null, '14px', null, '100%'),$retirada_usuario_id],[new TLabel("Livro:", null, '14px', null, '100%'),$item_id]);
        $row1->layout = ['col-sm-6','col-sm-6'];

        // keep the form filled during navigation with session data
        $this->form->setData( TSession::getValue(__CLASS__.'_filter_data') );

        $btn_onsearch = $this->form->addAction("Buscar", new TAction([$this, 'onSearch']), 'fas:search #ffffff');
        $this->btn_onsearch = $btn_onsearch;
        $btn_onsearch->addStyleClass('btn-primary'); 

        $this->cardView = new TCardView;

        $this->cardView->setContentHeight(170);
        $this->cardView->setTitleTemplate('{item->livro->titulo}');
        $this->cardView->setItemTemplate("<b>Cód:</b>  {item->barcode} <br/>
<b>Editora:</b>  {item->livro->editora->nome} <br/>
<b>Autor:</b>  {item->livro->autor->nome} <br/>");

        $this->cardView->setItemDatabase(self::$database);

        $this->filter_criteria = new TCriteria;

        $filterVar = NULL;
        $this->filter_criteria->add(new TFilter('dt_devolucao', 'is', $filterVar));

        $action_ItemRetiradaCardList_onDevolver = new TAction(['ItemRetiradaCardList', 'onDevolver'], ['key'=> '{id}']);

        $this->cardView->addAction($action_ItemRetiradaCardList_onDevolver, "Devolver", 'fas:undo #FF9800', null, "Devolver", false); 

        $panel = new TPanelGroup;
        $panel->add($this->cardView);

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(TBreadCrumb::create(["Circulação","Devolver"]));
        $container->add($this->form);
        $container->add($panel);

        $this->cardView->setUseButton();

        parent::add($container);

    }

    public function onDevolver($param = null) 
    { 
        if(isset($param['devolver']) && $param['devolver'] == 1)
        {
            try
            {
                $key = $param['key'];
                TTransaction::open(self::$database);
                $object = new ItemRetirada($key, FALSE); 
                $object->dt_devolucao = date('Y-m-d');
                $object->store();

                $object->item->estado_id = EstadoItem::DISPONIVEL;
                $object->item->store();

                TTransaction::close();

                $this->onReload( $param );
                TToast::show('info', 'Registro devolvido');
            }
            catch (Exception $e)
            {
                new TMessage('error', $e->getMessage());
                TTransaction::rollback();
            }
        }
        else
        {
            $action = new TAction(array($this, 'onDevolver'));
            $action->setParameters($param);
            $action->setParameter('devolver', 1);
            new TQuestion('Devolver ?', $action);   
        }
    }

    /**
     * Register the filter in the session
     */
    public function onSearch($param = null)
    {
        // get the search form data
        $data = $this->form->getData();
        $filters = [];

        TSession::setValue(__CLASS__.'_filter_data', NULL);
        TSession::setValue(__CLASS__.'_filters', NULL);

        if (isset($data->retirada_usuario_id) AND ( (is_scalar($data->retirada_usuario_id) AND $data->retirada_usuario_id !== '') OR (is_array($data->retirada_usuario_id) AND (!empty($data->retirada_usuario_id)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE usuario_id = '{$data->retirada_usuario_id}')");// create the filter 
        }

        if (isset($data->item_id) AND ( (is_scalar($data->item_id) AND $data->item_id !== '') OR (is_array($data->item_id) AND (!empty($data->item_id)) )) )
        {

            $filters[] = new TFilter('item_id', '=', $data->item_id);// create the filter 
        }

        $param = array();
        $param['offset']     = 0;
        $param['first_page'] = 1;

        // fill the form with data again
        $this->form->setData($data);

        // keep the search data in the session
        TSession::setValue(__CLASS__.'_filter_data', $data);
        TSession::setValue(__CLASS__.'_filters', $filters);

        $this->onReload($param);
    }

    public function onReload($param = NULL)
    {
        try
        {
            if (empty($_REQUEST['method']) || ($_REQUEST['method'] == 'onShow'))
            {
                return;
            }

            // open a transaction with database 'biblioteca'
            TTransaction::open(self::$database);

            // creates a repository for ItemRetirada
            $repository = new TRepository(self::$activeRecord);
            $limit = 0;

            $criteria = clone $this->filter_criteria;

            if (empty($param['order']))
            {
                $param['order'] = 'dt_devolucao';    
            }

            if (empty($param['direction']))
            {
                $param['direction'] = 'desc';
            }

            $criteria->setProperties($param); // order, offset
            $criteria->setProperty('limit', $limit);

            if($filters = TSession::getValue(__CLASS__.'_filters'))
            {
                foreach ($filters as $filter) 
                {
                    $criteria->add($filter);       
                }
            }

            // load the objects according to criteria
            $objects = $repository->load($criteria, FALSE);

            $this->cardView->clear();
            if ($objects)
            {
                // iterate the collection of active records
                foreach ($objects as $object)
                {

                    $this->cardView->addItem($object);

                }
            }

            // reset the criteria for record count
            $criteria->resetProperties();
            $count= $repository->count($criteria);

            // close the transaction
            TTransaction::close();
            $this->loaded = true;
        }
        catch (Exception $e) // in case of exception
        {
            // shows the exception error message
            new TMessage('error', $e->getMessage());
            // undo all pending operations
            TTransaction::rollback();
        }
    }

    public function onShow($param = null)
    {

    }

    /**
     * method show()
     * Shows the page
     */
    public function show()
    {
        if (!$this->loaded AND (!isset($_GET['method']) OR !(in_array($_GET['method'],  $this->showMethods))) )
        {
            if (func_num_args() > 0)
            {
                $this->onReload( func_get_arg(0) );
            }
            else
            {
                $this->onReload();
            }
        }
        parent::show();
    }

}

