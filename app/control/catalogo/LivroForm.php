<?php

class LivroForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = 'biblioteca';
    private static $activeRecord = 'Livro';
    private static $primaryKey = 'id';
    private static $formName = 'form_LivroForm';

    use BuilderMasterDetailFieldListTrait;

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

        // creates the form
        $this->form = new BootstrapFormBuilder(self::$formName);
        // define the form title
        $this->form->setFormTitle("Cadastro de livro");

        $criteria_autor_id = new TCriteria();
        $criteria_classificacao_id = new TCriteria();
        $criteria_editora_id = new TCriteria();
        $criteria_colecao_id = new TCriteria();
        $criteria_livro_autor_livro_autor_id = new TCriteria();
        $criteria_livro_assunto_livro_assunto_id = new TCriteria();
        $criteria_item_livro_estado_id = new TCriteria();

        $id = new TEntry('id');
        $isbn = new TEntry('isbn');
        $titulo = new TEntry('titulo');
        $autor_id = new TDBUniqueSearch('autor_id', 'biblioteca', 'Autor', 'id', 'nome','nome asc' , $criteria_autor_id );
        $classificacao_id = new TDBCombo('classificacao_id', 'biblioteca', 'Classificacao', 'id', '{descricao}','descricao asc' , $criteria_classificacao_id );
        $editora_id = new TDBCombo('editora_id', 'biblioteca', 'Editora', 'id', '{nome}','nome asc' , $criteria_editora_id );
        $edicao = new TEntry('edicao');
        $colecao_id = new TDBCombo('colecao_id', 'biblioteca', 'Colecao', 'id', '{descricao}','descricao asc' , $criteria_colecao_id );
        $publicacao_data = new TDate('publicacao_data');
        $publicacao_local = new TEntry('publicacao_local');
        $numero_chamada = new TEntry('numero_chamada');
        $volume = new TEntry('volume');
        $resumo = new TEntry('resumo');
        $notas = new TEntry('notas');
        $livro_autor_livro_id = new THidden('livro_autor_livro_id[]');
        $livro_autor_livro___row__id = new THidden('livro_autor_livro___row__id[]');
        $livro_autor_livro___row__data = new THidden('livro_autor_livro___row__data[]');
        $livro_autor_livro_autor_id = new TDBCombo('livro_autor_livro_autor_id[]', 'biblioteca', 'Autor', 'id', '{nome}','nome asc' , $criteria_livro_autor_livro_autor_id );
        $this->fieldList_autores = new TFieldList();
        $livro_assunto_livro_id = new THidden('livro_assunto_livro_id[]');
        $livro_assunto_livro___row__id = new THidden('livro_assunto_livro___row__id[]');
        $livro_assunto_livro___row__data = new THidden('livro_assunto_livro___row__data[]');
        $livro_assunto_livro_assunto_id = new TDBCombo('livro_assunto_livro_assunto_id[]', 'biblioteca', 'Assunto', 'id', '{nome}','nome asc' , $criteria_livro_assunto_livro_assunto_id );
        $this->fieldList_assuntos = new TFieldList();
        $item_livro_id = new THidden('item_livro_id[]');
        $item_livro___row__id = new THidden('item_livro___row__id[]');
        $item_livro___row__data = new THidden('item_livro___row__data[]');
        $item_livro_barcode = new TEntry('item_livro_barcode[]');
        $item_livro_estado_id = new TDBCombo('item_livro_estado_id[]', 'biblioteca', 'EstadoItem', 'id', '{descricao}','descricao asc' , $criteria_item_livro_estado_id );
        $item_livro_custo = new TNumeric('item_livro_custo[]', '2', ',', '.' );
        $item_livro_dt_aquisicao = new TDate('item_livro_dt_aquisicao[]');
        $item_livro_notas = new TEntry('item_livro_notas[]');
        $this->fieldList_itens = new TFieldList();

        $this->fieldList_autores->addField(null, $livro_autor_livro_id, []);
        $this->fieldList_autores->addField(null, $livro_autor_livro___row__id, ['uniqid' => true]);
        $this->fieldList_autores->addField(null, $livro_autor_livro___row__data, []);
        $this->fieldList_autores->addField(new TLabel("Autor", null, '14px', null), $livro_autor_livro_autor_id, ['width' => '100%']);

        $this->fieldList_autores->width = '100%';
        $this->fieldList_autores->setFieldPrefix('livro_autor_livro');
        $this->fieldList_autores->name = 'fieldList_autores';

        $this->criteria_fieldList_autores = new TCriteria();
        $this->default_item_fieldList_autores = new stdClass();

        $this->form->addField($livro_autor_livro_id);
        $this->form->addField($livro_autor_livro___row__id);
        $this->form->addField($livro_autor_livro___row__data);
        $this->form->addField($livro_autor_livro_autor_id);

        $this->fieldList_autores->setRemoveAction(null, 'fas:times #dd5a43', "Excluír");

        $this->fieldList_assuntos->addField(null, $livro_assunto_livro_id, []);
        $this->fieldList_assuntos->addField(null, $livro_assunto_livro___row__id, ['uniqid' => true]);
        $this->fieldList_assuntos->addField(null, $livro_assunto_livro___row__data, []);
        $this->fieldList_assuntos->addField(new TLabel("Assunto", null, '14px', null), $livro_assunto_livro_assunto_id, ['width' => '100%']);

        $this->fieldList_assuntos->width = '100%';
        $this->fieldList_assuntos->setFieldPrefix('livro_assunto_livro');
        $this->fieldList_assuntos->name = 'fieldList_assuntos';

        $this->criteria_fieldList_assuntos = new TCriteria();
        $this->default_item_fieldList_assuntos = new stdClass();

        $this->form->addField($livro_assunto_livro_id);
        $this->form->addField($livro_assunto_livro___row__id);
        $this->form->addField($livro_assunto_livro___row__data);
        $this->form->addField($livro_assunto_livro_assunto_id);

        $this->fieldList_assuntos->setRemoveAction(null, 'fas:times #dd5a43', "Excluír");

        $this->fieldList_itens->addField(null, $item_livro_id, []);
        $this->fieldList_itens->addField(null, $item_livro___row__id, ['uniqid' => true]);
        $this->fieldList_itens->addField(null, $item_livro___row__data, []);
        $this->fieldList_itens->addField(new TLabel("Código de barras", null, '14px', null), $item_livro_barcode, ['width' => '20%']);
        $this->fieldList_itens->addField(new TLabel("Estado", null, '14px', null), $item_livro_estado_id, ['width' => '20%']);
        $this->fieldList_itens->addField(new TLabel("Custo", null, '14px', null), $item_livro_custo, ['width' => '10%']);
        $this->fieldList_itens->addField(new TLabel("Data de aquisição", null, '14px', null), $item_livro_dt_aquisicao, ['width' => '20%']);
        $this->fieldList_itens->addField(new TLabel("Notas", null, '14px', null), $item_livro_notas, ['width' => '30%']);

        $this->fieldList_itens->width = '100%';
        $this->fieldList_itens->setFieldPrefix('item_livro');
        $this->fieldList_itens->name = 'fieldList_itens';

        $this->criteria_fieldList_itens = new TCriteria();
        $this->default_item_fieldList_itens = new stdClass();

        $this->form->addField($item_livro_id);
        $this->form->addField($item_livro___row__id);
        $this->form->addField($item_livro___row__data);
        $this->form->addField($item_livro_barcode);
        $this->form->addField($item_livro_estado_id);
        $this->form->addField($item_livro_custo);
        $this->form->addField($item_livro_dt_aquisicao);
        $this->form->addField($item_livro_notas);

        $this->fieldList_itens->setRemoveAction(null, 'fas:times #dd5a43', "Excluír");

        $isbn->addValidation("ISBN", new TRequiredValidator()); 
        $titulo->addValidation("Título", new TRequiredValidator()); 
        $autor_id->addValidation("Autor", new TRequiredValidator()); 
        $classificacao_id->addValidation("Classificação", new TRequiredValidator()); 
        $editora_id->addValidation("Editora", new TRequiredValidator()); 
        $edicao->addValidation("Edição", new TRequiredValidator()); 
        $colecao_id->addValidation("Coleção", new TRequiredValidator()); 
        $publicacao_data->addValidation("Data de publicação", new TRequiredValidator()); 
        $livro_autor_livro_autor_id->addValidation("Autor", new TRequiredListValidator()); 
        $livro_assunto_livro_assunto_id->addValidation("Assunto", new TRequiredListValidator()); 
        $item_livro_barcode->addValidation("Código de barras", new TRequiredListValidator()); 
        $item_livro_estado_id->addValidation("Estado", new TRequiredListValidator()); 
        $item_livro_custo->addValidation("Custo", new TRequiredListValidator()); 
        $item_livro_dt_aquisicao->addValidation("Data de aquisição", new TRequiredListValidator()); 

        $id->setEditable(false);
        $autor_id->setMinLength(2);
        $item_livro_barcode->setInnerIcon(new TImage('fas:barcode #000000'), 'left');
        $publicacao_data->setDatabaseMask('yyyy-mm-dd');
        $item_livro_dt_aquisicao->setDatabaseMask('yyyy-mm-dd');

        $autor_id->setMask('{nome}');
        $publicacao_data->setMask('dd/mm/yyyy');
        $item_livro_dt_aquisicao->setMask('dd/mm/yyyy');

        $isbn->setMaxLength(100);
        $titulo->setMaxLength(100);
        $edicao->setMaxLength(100);
        $volume->setMaxLength(100);
        $numero_chamada->setMaxLength(100);
        $publicacao_local->setMaxLength(100);

        $editora_id->enableSearch();
        $colecao_id->enableSearch();
        $classificacao_id->enableSearch();
        $item_livro_estado_id->enableSearch();
        $livro_autor_livro_autor_id->enableSearch();
        $livro_assunto_livro_assunto_id->enableSearch();

        $id->setSize('100%');
        $isbn->setSize('100%');
        $notas->setSize('100%');
        $titulo->setSize('100%');
        $edicao->setSize('100%');
        $volume->setSize('100%');
        $resumo->setSize('100%');
        $autor_id->setSize('100%');
        $editora_id->setSize('100%');
        $colecao_id->setSize('100%');
        $numero_chamada->setSize('100%');
        $publicacao_data->setSize('100%');
        $classificacao_id->setSize('100%');
        $publicacao_local->setSize('100%');
        $item_livro_custo->setSize('100%');
        $item_livro_notas->setSize('100%');
        $item_livro_barcode->setSize('100%');
        $item_livro_estado_id->setSize('100%');
        $item_livro_dt_aquisicao->setSize('100%');
        $livro_autor_livro_autor_id->setSize('100%');
        $livro_assunto_livro_assunto_id->setSize('100%');

        $this->form->appendPage("Dados básicos");

        $this->form->addFields([new THidden('current_tab')]);
        $this->form->setTabFunction("$('[name=current_tab]').val($(this).attr('data-current_page'));");

        $row1 = $this->form->addFields([new TLabel("Cód:", null, '14px', null, '100%'),$id],[],[new TLabel("ISBN:", '#ff0000', '14px', null, '100%'),$isbn]);
        $row1->layout = [' col-sm-2',' col-sm-7',' col-sm-3'];

        $row2 = $this->form->addFields([new TLabel("Título:", '#ff0000', '14px', null, '100%'),$titulo],[new TLabel("Autor:", '#ff0000', '14px', null, '100%'),$autor_id]);
        $row2->layout = ['col-sm-6','col-sm-6'];

        $row3 = $this->form->addFields([new TLabel("Classificação:", '#ff0000', '14px', null, '100%'),$classificacao_id],[new TLabel("Editora:", '#ff0000', '14px', null, '100%'),$editora_id]);
        $row3->layout = ['col-sm-6','col-sm-6'];

        $row4 = $this->form->addFields([new TLabel("Edição:", '#ff0000', '14px', null, '100%'),$edicao],[new TLabel("Coleção:", '#ff0000', '14px', null, '100%'),$colecao_id]);
        $row4->layout = [' col-sm-6',' col-sm-6'];

        $row5 = $this->form->addFields([new TLabel("Data de publicação:", '#ff0000', '14px', null, '100%'),$publicacao_data],[new TLabel("Local de pubicação:", null, '14px', null, '100%'),$publicacao_local]);
        $row5->layout = [' col-sm-6',' col-sm-6'];

        $row6 = $this->form->addFields([new TLabel("Nº chamada:", null, '14px', null, '100%'),$numero_chamada],[new TLabel("Volume:", null, '14px', null, '100%'),$volume]);
        $row6->layout = [' col-sm-6',' col-sm-6'];

        $row7 = $this->form->addFields([new TLabel("Resumo:", null, '14px', null, '100%'),$resumo],[new TLabel("Notas:", null, '14px', null, '100%'),$notas]);
        $row7->layout = ['col-sm-6','col-sm-6'];

        $this->form->appendPage("Autores");
        $row8 = $this->form->addFields([$this->fieldList_autores]);
        $row8->layout = [' col-sm-12'];

        $this->form->appendPage("Assuntos");
        $row9 = $this->form->addFields([$this->fieldList_assuntos]);
        $row9->layout = [' col-sm-12'];

        $this->form->appendPage("Exemplares");
        $row10 = $this->form->addFields([$this->fieldList_itens]);
        $row10->layout = [' col-sm-12'];

        // create the form actions
        $btn_onsave = $this->form->addAction("Salvar", new TAction([$this, 'onSave'],['static' => 1]), 'fas:save #ffffff');
        $this->btn_onsave = $btn_onsave;
        $btn_onsave->addStyleClass('btn-primary'); 

        $btn_onclear = $this->form->addAction("Limpar formulário", new TAction([$this, 'onClear']), 'fas:eraser #dd5a43');
        $this->btn_onclear = $btn_onclear;

        $btn_onshow = $this->form->addAction("Voltar", new TAction(['LivroList', 'onShow']), 'fas:arrow-left #000000');
        $this->btn_onshow = $btn_onshow;

        parent::setTargetContainer('adianti_right_panel');

        $btnClose = new TButton('closeCurtain');
        $btnClose->class = 'btn btn-sm btn-default';
        $btnClose->style = 'margin-right:10px;';
        $btnClose->onClick = "Template.closeRightPanel();";
        $btnClose->setLabel("Fechar");
        $btnClose->setImage('fas:times');

        $this->form->addHeaderWidget($btnClose);

        parent::add($this->form);

    }

    public function onSave($param = null) 
    {
        try
        {
            TTransaction::open(self::$database); // open a transaction

            $messageAction = null;

            $this->form->validate(); // validate form data

            $object = new Livro(); // create an empty object 

            $data = $this->form->getData(); // get form data as array
            $object->fromArray( (array) $data); // load the object with data

            $object->store(); // save the object 

            $loadPageParam = [];

            if(!empty($param['target_container']))
            {
                $loadPageParam['target_container'] = $param['target_container'];
            }

            $livro_autor_livro_items = $this->storeItems('LivroAutor', 'livro_id', $object, $this->fieldList_autores, function($masterObject, $detailObject){ 

                //code here

            }, $this->criteria_fieldList_autores); 

            $livro_assunto_livro_items = $this->storeItems('LivroAssunto', 'livro_id', $object, $this->fieldList_assuntos, function($masterObject, $detailObject){ 

                //code here

            }, $this->criteria_fieldList_assuntos); 

            $item_livro_items = $this->storeItems('Item', 'livro_id', $object, $this->fieldList_itens, function($masterObject, $detailObject){ 

                //code here

            }, $this->criteria_fieldList_itens); 

            // get the generated {PRIMARY_KEY}
            $data->id = $object->id; 

            $this->form->setData($data); // fill form data
            TTransaction::close(); // close the transaction

            TToast::show('success', "Registro salvo", 'topRight', 'far:check-circle');
            TApplication::loadPage('LivroList', 'onShow', $loadPageParam); 

                        TScript::create("Template.closeRightPanel();");
            TForm::sendData(self::$formName, (object)['id' => $object->id]);

        }
        catch (Exception $e) // in case of exception
        {

            new TMessage('error', $e->getMessage()); // shows the exception error message
            $this->form->setData( $this->form->getData() ); // keep form data
            TTransaction::rollback(); // undo all pending operations
        }
    }

    public function onEdit( $param )
    {
        try
        {
            if (isset($param['key']))
            {
                $key = $param['key'];  // get the parameter $key
                TTransaction::open(self::$database); // open a transaction

                $object = new Livro($key); // instantiates the Active Record 

                $this->fieldList_autores_items = $this->loadItems('LivroAutor', 'livro_id', $object, $this->fieldList_autores, function($masterObject, $detailObject, $objectItems){ 

                    //code here

                }, $this->criteria_fieldList_autores); 

                $this->fieldList_assuntos_items = $this->loadItems('LivroAssunto', 'livro_id', $object, $this->fieldList_assuntos, function($masterObject, $detailObject, $objectItems){ 

                    //code here

                }, $this->criteria_fieldList_assuntos); 

                $this->fieldList_itens_items = $this->loadItems('Item', 'livro_id', $object, $this->fieldList_itens, function($masterObject, $detailObject, $objectItems){ 

                    //code here

                }, $this->criteria_fieldList_itens); 

                $this->form->setData($object); // fill the form 

                TTransaction::close(); // close the transaction 
            }
            else
            {
                $this->form->clear();
            }
        }
        catch (Exception $e) // in case of exception
        {
            new TMessage('error', $e->getMessage()); // shows the exception error message
            TTransaction::rollback(); // undo all pending operations
        }
    }

    /**
     * Clear form data
     * @param $param Request
     */
    public function onClear( $param )
    {
        $this->form->clear(true);

        $this->fieldList_autores->addHeader();
        $this->fieldList_autores->addDetail($this->default_item_fieldList_autores);

        $this->fieldList_autores->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

        $this->fieldList_assuntos->addHeader();
        $this->fieldList_assuntos->addDetail($this->default_item_fieldList_assuntos);

        $this->fieldList_assuntos->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

        $this->fieldList_itens->addHeader();
        $this->fieldList_itens->addDetail($this->default_item_fieldList_itens);

        $this->fieldList_itens->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

    }

    public function onShow($param = null)
    {
        $this->fieldList_autores->addHeader();
        $this->fieldList_autores->addDetail($this->default_item_fieldList_autores);

        $this->fieldList_autores->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

        $this->fieldList_assuntos->addHeader();
        $this->fieldList_assuntos->addDetail($this->default_item_fieldList_assuntos);

        $this->fieldList_assuntos->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

        $this->fieldList_itens->addHeader();
        $this->fieldList_itens->addDetail($this->default_item_fieldList_itens);

        $this->fieldList_itens->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

    } 

    public static function getFormName()
    {
        return self::$formName;
    }

}

