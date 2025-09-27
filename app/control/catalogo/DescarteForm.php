<?php

class DescarteForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = '';
    private static $activeRecord = '';
    private static $primaryKey = '';
    private static $formName = 'form_DescarteForm';

    use BuilderMasterDetailFieldListTrait;

    /**
     * Form constructor
     * @param $param Request
     */
    public function __construct( $param = null)
    {
        parent::__construct();

        if(!empty($param['target_container']))
        {
            $this->adianti_target_container = $param['target_container'];
        }

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);
        // define the form title
        $this->form->setFormTitle("Descarte");

        $criteria_item_id = new TCriteria();

        $filterVar = EstadoItem::DISPONIVEL;
        $criteria_item_id->add(new TFilter('estado_id', '=', $filterVar)); 

        $item_livro_id = new THidden('item_livro_id[]');
        $item_livro___row__id = new THidden('item_livro___row__id[]');
        $item_livro___row__data = new THidden('item_livro___row__data[]');
        $item_id = new TDBUniqueSearch('item_id[]', 'biblioteca', 'Item', 'id', 'barcode','id asc' , $criteria_item_id );
        $this->fieldList_items = new TFieldList();

        $this->fieldList_items->addField(null, $item_livro_id, []);
        $this->fieldList_items->addField(null, $item_livro___row__id, ['uniqid' => true]);
        $this->fieldList_items->addField(null, $item_livro___row__data, []);
        $this->fieldList_items->addField(new TLabel("Livro", null, '14px', null), $item_id, ['width' => '100%']);

        $this->fieldList_items->width = '100%';
        $this->fieldList_items->setFieldPrefix('item_livro');
        $this->fieldList_items->name = 'fieldList_items';

        $this->criteria_fieldList_items = new TCriteria();
        $this->default_item_fieldList_items = new stdClass();

        $this->form->addField($item_livro_id);
        $this->form->addField($item_livro___row__id);
        $this->form->addField($item_livro___row__data);
        $this->form->addField($item_id);

        $this->fieldList_items->setRemoveAction(null, 'fas:times #dd5a43', "Excluír");

        $item_id->setChangeAction(new TAction([$this,'onChange']));

        $item_id->setSize('100%');
        $item_id->setMinLength(2);
        $item_id->setMask('({barcode}) {livro->titulo}');


        $item_id->setFilterColumns(["barcode", "(SELECT titulo FROM livro WHERE livro.id = livro_id)"]);

        $row1 = $this->form->addFields([$this->fieldList_items]);
        $row1->layout = [' col-sm-12'];

        // create the form actions
        $btn_ondescartar = $this->form->addAction("Descartar", new TAction([$this, 'onDescartar'],['static' => 1]), 'fas:trash-alt #ffffff');
        $this->btn_ondescartar = $btn_ondescartar;
        $btn_ondescartar->addStyleClass('btn-primary'); 

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        if(empty($param['target_container']))
        {
            $container->add(TBreadCrumb::create(["Catálogo","Descarte"]));
        }
        $container->add($this->form);

        parent::add($container);

    }

    public static function onChange($param = null) 
    {
        try 
        {
            if (! empty($param['key']))
            {
                TFieldList::addRows('fieldList_items', 1);
                TScript::create("$('[name=\"item_id[]\"]:last').select2('open');");
            }

        }
        catch (Exception $e) 
        {
            new TMessage('error', $e->getMessage());    
        }
    }

    public function onDescartar($param = null) 
    {
        try
        {
            TTransaction::open('biblioteca');

            $data = $this->fieldList_items->getPostData();

            if ($data)
            {
                foreach ($data as $item)
                {
                    if (empty($item->item_id))
                    {
                        continue;
                    }

                    $item = Item::find($item->item_id);
                    $item->estado_id = EstadoItem::DESCARTADO;
                    $item->store();
                }
            }

            new TMessage('info', 'Livros descartados', new TAction([__CLASS__, 'onShow']));

            TTransaction::close();
        }
        catch (Exception $e)
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    }

    public function onShow($param = null)
    {               
        $this->fieldList_items->addHeader();
        $this->fieldList_items->addDetail($this->default_item_fieldList_items);

        $this->fieldList_items->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

    } 

}

