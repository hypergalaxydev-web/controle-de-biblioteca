<?php

class RetiradaPendenteList extends TPage
{
    private $form; // form
    private $datagrid; // listing
    private $pageNavigation;
    private $loaded;
    private $filter_criteria;
    private static $database = 'biblioteca';
    private static $activeRecord = 'ItemRetirada';
    private static $primaryKey = 'id';
    private static $formName = 'form_ItemRetiradaList';
    private $showMethods = ['onReload', 'onSearch', 'onRefresh', 'onClearFilters'];
    private $limit = 20;

    /**
     * Class constructor
     * Creates the page, the form and the listing
     */
    public function __construct($param = null)
    {
        parent::__construct();

        if(!empty($param['target_container']))
        {
            $this->adianti_target_container = $param['target_container'];
        }

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);

        // define the form title
        $this->form->setFormTitle("Pendentes");
        $this->limit = 20;

        $criteria_item_id = new TCriteria();

        $item_id = new TDBCombo('item_id', 'biblioteca', 'Item', 'id', '{livro->titulo}','barcode asc' , $criteria_item_id );
        $dt_devolucao = new TDate('dt_devolucao');
        $dt_fim = new TDate('dt_fim');


        $item_id->enableSearch();
        $dt_fim->setMask('dd/mm/yyyy');
        $dt_devolucao->setMask('dd/mm/yyyy');

        $dt_fim->setDatabaseMask('yyyy-mm-dd');
        $dt_devolucao->setDatabaseMask('yyyy-mm-dd');

        $dt_fim->setSize(110);
        $item_id->setSize('100%');
        $dt_devolucao->setSize(110);

        $row1 = $this->form->addFields([new TLabel("Livro:", null, '14px', null, '100%'),$item_id],[new TLabel("Data de vencimento:", null, '14px', null, '100%'),$dt_devolucao,new TLabel("até", null, '14px', null),$dt_fim]);
        $row1->layout = [' col-sm-8',' col-sm-4'];

        // keep the form filled during navigation with session data
        $this->form->setData( TSession::getValue(__CLASS__.'_filter_data') );

        $btn_onsearch = $this->form->addAction("Buscar", new TAction([$this, 'onSearch']), 'fas:search #ffffff');
        $this->btn_onsearch = $btn_onsearch;
        $btn_onsearch->addStyleClass('btn-primary'); 

        // creates a Datagrid
        $this->datagrid = new TDataGrid;
        $this->datagrid->disableHtmlConversion();
        $this->datagrid->setId(__CLASS__.'_datagrid');

        $this->datagrid_form = new TForm('datagrid_'.self::$formName);
        $this->datagrid_form->onsubmit = 'return false';

        $this->datagrid = new BootstrapDatagridWrapper($this->datagrid);
        $this->filter_criteria = new TCriteria;

        $filterVar = TSession::getValue('usuario_id')??0;
        $this->filter_criteria->add(new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE usuario_id = '{$filterVar}')"));
        $filterVar = NULL;
        $this->filter_criteria->add(new TFilter('dt_devolucao', 'is', $filterVar));

        $this->datagrid->style = 'width: 100%';
        $this->datagrid->setHeight(250);

        $column_item_barcode_item_livro_titulo = new TDataGridColumn('({item->barcode}) {item->livro->titulo}', "Livro", 'left');
        $column_retirada_dt_emprestimo_transformed = new TDataGridColumn('retirada->dt_emprestimo', "Empréstimo", 'center' , '150px');
        $column_retirada_dt_vencimento_transformed = new TDataGridColumn('retirada->dt_vencimento', "Vencimento", 'center' , '150px');

        $column_retirada_dt_emprestimo_transformed->setTransformer(function($value, $object, $row, $cell = null, $last_row = null)
        {
            if(!empty(trim((string) $value)))
            {
                try
                {
                    $date = new DateTime($value);
                    return $date->format('d/m/Y');
                }
                catch (Exception $e)
                {
                    return $value;
                }
            }
        });

        $column_retirada_dt_vencimento_transformed->setTransformer(function($value, $object, $row, $cell = null, $last_row = null)
        {
            if(!empty(trim((string) $value)))
            {
                try
                {
                    $date = new DateTime($value);
                    return $date->format('d/m/Y');
                }
                catch (Exception $e)
                {
                    return $value;
                }
            }
        });        

        $this->datagrid->addColumn($column_item_barcode_item_livro_titulo);
        $this->datagrid->addColumn($column_retirada_dt_emprestimo_transformed);
        $this->datagrid->addColumn($column_retirada_dt_vencimento_transformed);


        // create the datagrid model
        $this->datagrid->createModel();

        // creates the page navigation
        $this->pageNavigation = new TPageNavigation;
        $this->pageNavigation->enableCounters();
        $this->pageNavigation->setAction(new TAction(array($this, 'onReload')));
        $this->pageNavigation->setWidth($this->datagrid->getWidth());

        $panel = new TPanelGroup();
        $panel->datagrid = 'datagrid-container';
        $this->datagridPanel = $panel;
        $this->datagrid_form->add($this->datagrid);
        $panel->add($this->datagrid_form);

        $panel->getBody()->class .= ' table-responsive';

        $panel->addFooter($this->pageNavigation);

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        if(empty($param['target_container']))
        {
            $container->add(TBreadCrumb::create(["Retiradas","Pendentes"]));
        }
        $container->add($this->form);
        $container->add($panel);

        parent::add($container);

    }

    /**
     * Register the filter in the session
     */
    public function onSearch($param = null)
    {
        $data = $this->form->getData();
        $filters = [];

        TSession::setValue(__CLASS__.'_filter_data', NULL);
        TSession::setValue(__CLASS__.'_filters', NULL);

        if (isset($data->item_id) AND ( (is_scalar($data->item_id) AND $data->item_id !== '') OR (is_array($data->item_id) AND (!empty($data->item_id)) )) )
        {

            $filters[] = new TFilter('item_id', '=', $data->item_id);// create the filter 
        }

        if (isset($data->dt_devolucao) AND ( (is_scalar($data->dt_devolucao) AND $data->dt_devolucao !== '') OR (is_array($data->dt_devolucao) AND (!empty($data->dt_devolucao)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE dt_vencimento >= '{$data->dt_devolucao}')");// create the filter 
        }

        if (isset($data->dt_fim) AND ( (is_scalar($data->dt_fim) AND $data->dt_fim !== '') OR (is_array($data->dt_fim) AND (!empty($data->dt_fim)) )) )
        {

            $filters[] = new TFilter('retirada_id', 'in', "(SELECT id FROM retirada WHERE dt_vencimento <= '{$data->dt_fim}')");// create the filter 
        }

        // fill the form with data again
        $this->form->setData($data);

        // keep the search data in the session
        TSession::setValue(__CLASS__.'_filter_data', $data);
        TSession::setValue(__CLASS__.'_filters', $filters);

        $this->onReload(['offset' => 0, 'first_page' => 1]);
    }

    /**
     * Load the datagrid with data
     */
    public function onReload($param = NULL)
    {
        try
        {
            // open a transaction with database 'biblioteca'
            TTransaction::open(self::$database);

            // creates a repository for ItemRetirada
            $repository = new TRepository(self::$activeRecord);

            $criteria = clone $this->filter_criteria;

            if (empty($param['order']))
            {
                $param['order'] = 'id';    
            }

            if (empty($param['direction']))
            {
                $param['direction'] = 'desc';
            }

            $criteria->setProperties($param); // order, offset
            $criteria->setProperty('limit', $this->limit);

            if($filters = TSession::getValue(__CLASS__.'_filters'))
            {
                foreach ($filters as $filter) 
                {
                    $criteria->add($filter);       
                }
            }

            // load the objects according to criteria
            $objects = $repository->load($criteria, FALSE);

            $this->datagrid->clear();
            if ($objects)
            {
                // iterate the collection of active records
                foreach ($objects as $object)
                {

                    $row = $this->datagrid->addItem($object);
                    $row->id = "row_{$object->id}";

                }
            }

            // reset the criteria for record count
            $criteria->resetProperties();
            $count= $repository->count($criteria);

            $this->pageNavigation->setCount($count); // count of records
            $this->pageNavigation->setProperties($param); // order, page
            $this->pageNavigation->setLimit($this->limit); // limit

            // close the transaction
            TTransaction::close();
            $this->loaded = true;

            return $objects;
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
        // check if the datagrid is already loaded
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

    public static function manageRow($id, $param = [])
    {
        $list = new self($param);

        $openTransaction = TTransaction::getDatabase() != self::$database ? true : false;

        if($openTransaction)
        {
            TTransaction::open(self::$database);    
        }

        $object = new ItemRetirada($id);

        $row = $list->datagrid->addItem($object);
        $row->id = "row_{$object->id}";

        if($openTransaction)
        {
            TTransaction::close();    
        }

        TDataGrid::replaceRowById(__CLASS__.'_datagrid', $row->id, $row);
    }

}

