<?php

class LivroFormView extends TPage
{
    protected $form; // form
    private static $database = 'biblioteca';
    private static $activeRecord = 'Livro';
    private static $primaryKey = 'id';
    private static $formName = 'formView_Livro';

    /**
     * Form constructor
     * @param $param Request
     */
    public function __construct( $param )
    {
        parent::__construct();

        if(!empty($param['target_container']))
        {
            $this->adianti_target_container = $param['target_container'];
        }

        TTransaction::open(self::$database);
        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);
        $this->form->setTagName('div');

        $livro = new Livro($param['key']);
        // define the form title
        $this->form->setFormTitle("Consulta de livro");

        $label2 = new TLabel("Cód:", '', '12px', 'B', '100%');
        $text1 = new TTextDisplay($livro->id, '', '12px', '');
        $label4 = new TLabel("Título:", '', '12px', 'B', '100%');
        $text2 = new TTextDisplay($livro->titulo, '', '12px', '');
        $label8 = new TLabel("Coleção:", '', '12px', 'B', '100%');
        $text4 = new TTextDisplay($livro->colecao->descricao, '', '12px', '');
        $label10 = new TLabel("Autor:", '', '12px', 'B', '100%');
        $text5 = new TTextDisplay($livro->autor->nome, '', '12px', '');
        $label14 = new TLabel("Nº chamada:", '', '12px', 'B', '100%');
        $text6 = new TTextDisplay($livro->numero_chamada, '', '12px', '');
        $label16 = new TLabel("Volume:", '', '12px', 'B', '100%');
        $text8 = new TTextDisplay($livro->volume, '', '12px', '');
        $label18 = new TLabel("Classificação:", '', '12px', 'B', '100%');
        $text9 = new TTextDisplay($livro->classificacao->descricao, '', '12px', '');
        $label20 = new TLabel("Editora:", '', '12px', 'B', '100%');
        $text10 = new TTextDisplay($livro->editora->nome, '', '12px', '');
        $label22 = new TLabel("Local de pubicação:", '', '12px', 'B', '100%');
        $text11 = new TTextDisplay($livro->publicacao_local, '', '12px', '');
        $label24 = new TLabel("Data de publicação:", '', '12px', 'B', '100%');
        $text12 = new TTextDisplay(TDate::convertToMask($livro->publicacao_data, 'yyyy-mm-dd', 'dd/mm/yyyy'), '', '12px', '');
        $label6 = new TLabel("ISBN:", '', '12px', 'B', '100%');
        $text3 = new TTextDisplay($livro->isbn, '', '12px', '');
        $label12 = new TLabel("Edição:", '', '12px', 'B', '100%');
        $text7 = new TTextDisplay($livro->edicao, '', '12px', '');
        $label28 = new TLabel("Resumo:", '', '12px', 'B', '100%');
        $text13 = new TTextDisplay($livro->resumo, '', '12px', '');
        $label26 = new TLabel("Notas:", '', '12px', 'B', '100%');
        $text14 = new TTextDisplay($livro->notas, '', '12px', '');



        $row1 = $this->form->addFields([$label2,$text1],[$label4,$text2]);
        $row1->layout = [' col-sm-6',' col-sm-6'];

        $row2 = $this->form->addFields([$label8,$text4],[$label10,$text5]);
        $row2->layout = [' col-sm-6','col-sm-6'];

        $row3 = $this->form->addFields([$label14,$text6],[$label16,$text8],[$label18,$text9],[$label20,$text10]);
        $row3->layout = ['col-sm-3','col-sm-3',' col-sm-3',' col-sm-3'];

        $row4 = $this->form->addFields([$label22,$text11],[$label24,$text12],[$label6,$text3],[$label12,$text7]);
        $row4->layout = ['col-sm-3','col-sm-3',' col-sm-3',' col-sm-3'];

        $row5 = $this->form->addFields([$label28,$text13],[$label26,$text14]);
        $row5->layout = [' col-sm-6',' col-sm-6'];

        $this->item_livro_id_list = new TQuickGrid;
        $this->item_livro_id_list->disableHtmlConversion();
        $this->item_livro_id_list->style = 'width:100%';
        $this->item_livro_id_list->disableDefaultClick();

        $action_onShow = new TDataGridAction(array('DetalheItemView', 'onShow'));
        $action_onShow->setUseButton(false);
        $action_onShow->setButtonClass('btn btn-default btn-sm');
        $action_onShow->setLabel("Detalhar");
        $action_onShow->setImage('fas:expand-arrows-alt #2196F3');
        $action_onShow->setField('id');

        $action_onShow->setParameter('item_id', '{id}');
        $this->item_livro_id_list->addAction($action_onShow);

        $column_estado_descricao = $this->item_livro_id_list->addQuickColumn("Estado", 'estado->descricao', 'left');
        $column_barcode = $this->item_livro_id_list->addQuickColumn("Código de barras", 'barcode', 'left');

        $this->item_livro_id_list->createModel();

        $criteria_item_livro_id = new TCriteria();
        $criteria_item_livro_id->add(new TFilter('livro_id', '=', $livro->id));

        $criteria_item_livro_id->setProperty('order', 'id desc');

        $item_livro_id_items = Item::getObjects($criteria_item_livro_id);

        $this->item_livro_id_list->addItems($item_livro_id_items);

        $icon = new TImage('fas:book #FFC107');
        $title = new TTextDisplay("{$icon} ITENS", '#333', '12px', '{$fontStyle}');

        $panel = new TPanelGroup($title, '#FFFFFF');
        $panel->class = 'panel panel-default formView-detail';
        $panel->add(new BootstrapDatagridWrapper($this->item_livro_id_list));

        $this->form->addContent([$panel]);

        parent::setTargetContainer('adianti_right_panel');

        $btnClose = new TButton('closeCurtain');
        $btnClose->class = 'btn btn-sm btn-default';
        $btnClose->style = 'margin-right:10px;';
        $btnClose->onClick = "Template.closeRightPanel();";
        $btnClose->setLabel("Fechar");
        $btnClose->setImage('fas:times');

        $this->form->addHeaderWidget($btnClose);

        TTransaction::close();
        parent::add($this->form);

    }

    public function onShow($param = null)
    {     

    }

}

