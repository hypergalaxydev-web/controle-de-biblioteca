<?php

class UsuarioForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = 'biblioteca';
    private static $activeRecord = 'Usuario';
    private static $primaryKey = 'id';
    private static $formName = 'form_MembroForm';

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
        $this->form->setFormTitle("Cadastro de membro");

        $criteria_cidade_id = new TCriteria();
        $criteria_categoria_id = new TCriteria();

        $id = new TEntry('id');
        $nome = new TEntry('nome');
        $telefone = new TEntry('telefone');
        $dt_nascimento = new TDate('dt_nascimento');
        $cidade_id = new TDBCombo('cidade_id', 'biblioteca', 'Cidade', 'id', '{nome}','nome asc' , $criteria_cidade_id );
        $endereco = new TEntry('endereco');
        $email = new TEntry('email');
        $categoria_id = new TDBCombo('categoria_id', 'biblioteca', 'Categoria', 'id', '{descricao}','descricao asc' , $criteria_categoria_id );
        $login = new TEntry('login');
        $password = new TPassword('password');
        $dt_registro = new TDate('dt_registro');
        $dt_expiracao = new TDate('dt_expiracao');

        $nome->addValidation("Nome", new TRequiredValidator()); 
        $telefone->addValidation("Telefone", new TRequiredValidator()); 
        $cidade_id->addValidation("Cidade", new TRequiredValidator()); 
        $endereco->addValidation("Endereço", new TRequiredValidator()); 
        $email->addValidation("E-mail", new TRequiredValidator()); 
        $categoria_id->addValidation("Categoria", new TRequiredValidator()); 
        $login->addValidation("Login", new TRequiredValidator()); 
        $dt_registro->addValidation("Data de registro", new TRequiredValidator()); 
        $dt_expiracao->addValidation("Data de expiração", new TRequiredValidator()); 

        $id->setEditable(false);
        $cidade_id->enableSearch();
        $categoria_id->enableSearch();

        $dt_registro->setValue(date('d/m/Y'));
        $dt_expiracao->setValue(date('Y-m-d', strtotime('+ 1year')));

        $dt_registro->setDatabaseMask('yyyy-mm-dd');
        $dt_expiracao->setDatabaseMask('yyyy-mm-dd');
        $dt_nascimento->setDatabaseMask('yyyy-mm-dd');

        $dt_registro->setMask('dd/mm/yyyy');
        $dt_expiracao->setMask('dd/mm/yyyy');
        $telefone->setMask('(99) 9999-99999');
        $dt_nascimento->setMask('dd/mm/yyyy');

        $nome->setMaxLength(100);
        $email->setMaxLength(100);
        $login->setMaxLength(100);
        $telefone->setMaxLength(100);
        $endereco->setMaxLength(100);

        $id->setSize(100);
        $nome->setSize('100%');
        $email->setSize('100%');
        $login->setSize('100%');
        $telefone->setSize('100%');
        $endereco->setSize('100%');
        $password->setSize('100%');
        $cidade_id->setSize('100%');
        $dt_registro->setSize('100%');
        $categoria_id->setSize('100%');
        $dt_expiracao->setSize('100%');
        $dt_nascimento->setSize('100%');

        $row1 = $this->form->addFields([new TLabel("Cód:", null, '14px', null, '100%'),$id]);
        $row1->layout = ['col-sm-6'];

        $row2 = $this->form->addFields([new TLabel("Nome:", '#ff0000', '14px', null, '100%'),$nome],[new TLabel("Telefone:", '#ff0000', '14px', null, '100%'),$telefone],[new TLabel("Data de nascimento:", null, '14px', null, '100%'),$dt_nascimento]);
        $row2->layout = ['col-sm-6',' col-sm-3',' col-sm-3'];

        $row3 = $this->form->addFields([new TLabel("Cidade:", '#FF0000', '14px', null, '100%'),$cidade_id],[new TLabel("Endereço:", '#ff0000', '14px', null, '100%'),$endereco]);
        $row3->layout = [' col-sm-6','col-sm-6'];

        $row4 = $this->form->addFields([new TLabel("E-mail:", '#ff0000', '14px', null, '100%'),$email],[new TLabel("Categoria:", '#ff0000', '14px', null, '100%'),$categoria_id]);
        $row4->layout = [' col-sm-6',' col-sm-6'];

        $row5 = $this->form->addFields([new TLabel("Login:", '#ff0000', '14px', null, '100%'),$login],[new TLabel("Senha:", null, '14px', null, '100%'),$password]);
        $row5->layout = [' col-sm-6',' col-sm-6'];

        $row6 = $this->form->addFields([new TLabel("Data de registro:", '#FF0000', '14px', null, '100%'),$dt_registro],[new TLabel("Data de expiração:", '#FF0000', '14px', null, '100%'),$dt_expiracao]);
        $row6->layout = [' col-sm-6',' col-sm-6'];

        // create the form actions
        $btn_onsave = $this->form->addAction("Salvar", new TAction([$this, 'onSave']), 'fas:save #ffffff');
        $this->btn_onsave = $btn_onsave;
        $btn_onsave->addStyleClass('btn-primary'); 

        $btn_onclear = $this->form->addAction("Limpar formulário", new TAction([$this, 'onClear']), 'fas:eraser #dd5a43');
        $this->btn_onclear = $btn_onclear;

        $btn_onshow = $this->form->addAction("Voltar", new TAction(['UsuarioList', 'onShow']), 'fas:arrow-left #000000');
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

            $object = new Usuario(); // create an empty object 

            $data = $this->form->getData(); // get form data as array
            $object->fromArray( (array) $data); // load the object with data

            $object->store(); // save the object 

            $loadPageParam = [];

            if(!empty($param['target_container']))
            {
                $loadPageParam['target_container'] = $param['target_container'];
            }

            // get the generated {PRIMARY_KEY}
            $data->id = $object->id; 

            $this->form->setData($data); // fill form data
            TTransaction::close(); // close the transaction

            TToast::show('success', "Registro salvo", 'topRight', 'far:check-circle');
            TApplication::loadPage('UsuarioList', 'onShow', $loadPageParam); 

                        TScript::create("Template.closeRightPanel();"); 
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

                $object = new Usuario($key); // instantiates the Active Record 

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

    }

    public function onShow($param = null)
    {

    } 

    public static function getFormName()
    {
        return self::$formName;
    }

}

