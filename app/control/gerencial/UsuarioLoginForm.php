<?php

class UsuarioLoginForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = '';
    private static $activeRecord = '';
    private static $primaryKey = '';
    private static $formName = 'form_UsuarioLoginForm';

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
        $this->form->setFormTitle("Login Usuário");


        $login = new TEntry('login');
        $password = new TPassword('password');
        $button_entrar = new TButton('button_entrar');


        $button_entrar->setAction(new TAction([$this, 'onLogin']), "Entrar");
        $button_entrar->addStyleClass('btn-success');
        $button_entrar->setImage('fas:sign-in-alt #FFFFFF');
        $login->setSize('100%');
        $password->setSize('100%');


        $button_entrar->class .= ' btn-block';

        $row1 = $this->form->addFields([],[new TLabel("Login:", null, '14px', null, '100%'),$login]);
        $row1->layout = [' col-sm-4',' col-sm-4'];

        $row2 = $this->form->addFields([],[new TLabel("Senha:", null, '14px', null),$password]);
        $row2->layout = [' col-sm-4',' col-sm-4'];

        $row3 = $this->form->addFields([],[$button_entrar]);
        $row3->layout = [' col-sm-5',' col-sm-2'];

        // create the form actions

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        if(empty($param['target_container']))
        {
            $container->add(TBreadCrumb::create(["Gerencial","Login Usuário"]));
        }
        $container->add($this->form);

        parent::add($container);

    }

    public  function onLogin($param = null) 
    {
        try 
        {
            TTransaction::open('biblioteca');

            $this->form->validate();
            $data = $this->form->getData();
            $this->form->setData($data);

            $usuario = Usuario::where('login', '=', $data->login)->where('password', '=', $data->password)->first();

            if (! $usuario)
            {
                throw new Exception('Login ou Senha inválidos!');
            }

            if ($usuario->ativo == 'F' || $usuario->dt_expiracao < date('Y-m-d'))
            {
                throw new Exception('Usuário inativo');
            }

            TTransaction::close();

            TTransaction::open('permission');

            $systemuser = SystemUsers::find(Usuario::SYSTEM_USER_ID);

            ApplicationAuthenticationService::loadSessionVars($systemuser);

            TSession::setValue('usuario_id', $usuario->id);

            AdiantiCoreApplication::gotoPage('RetiradaPendenteList'); // reload

            TTransaction::close();

        }
        catch (Exception $e) 
        {
            $this->form->setData($this->form->getData());
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());    
        }
    }

    public function onShow($param = null)
    {               

    } 

}

