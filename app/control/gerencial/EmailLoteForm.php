<?php

class EmailLoteForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = '';
    private static $activeRecord = '';
    private static $primaryKey = '';
    private static $formName = 'form_EmailLoteForm';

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
        $this->form->setFormTitle("Envio de e-mail em lote");

        $criteria_categorias = new TCriteria();
        $criteria_usuarios = new TCriteria();

        $filterVar = 'T';
        $criteria_usuarios->add(new TFilter('ativo', '=', $filterVar)); 
        $filterVar = date('Y-m-d');
        $criteria_usuarios->add(new TFilter('dt_expiracao', '>=', $filterVar)); 

        $categorias = new TDBMultiSearch('categorias', 'biblioteca', 'Categoria', 'id', 'descricao','descricao asc' , $criteria_categorias );
        $usuarios = new TDBMultiSearch('usuarios', 'biblioteca', 'Usuario', 'id', 'nome','nome asc' , $criteria_usuarios );
        $subject = new TEntry('subject');
        $body = new THtmlEditor('body');

        $subject->addValidation("Assunto", new TRequiredValidator()); 
        $body->addValidation("Corpo do e-mail", new TRequiredValidator()); 

        $usuarios->setFilterColumns(["email","nome"]);
        $usuarios->setMinLength(2);
        $categorias->setMinLength(0);

        $usuarios->setMask('{nome}');
        $categorias->setMask('{descricao}');

        $subject->setSize('100%');
        $body->setSize('100%', 300);
        $usuarios->setSize('100%', 70);
        $categorias->setSize('100%', 70);


        $row1 = $this->form->addFields([new TLabel("Categoria:", null, '14px', null, '100%'),$categorias],[new TLabel("Usuários:", null, '14px', null, '100%'),$usuarios]);
        $row1->layout = ['col-sm-6','col-sm-6'];

        $row2 = $this->form->addFields([new TLabel("Assunto:", '#FF0000', '14px', null),$subject],[new TLabel("Corpo do e-mail:", '#FF0000', '14px', null),$body]);
        $row2->layout = [' col-sm-12',' col-sm-12'];

        // create the form actions
        $btn_onenviar = $this->form->addAction("Enviar", new TAction([$this, 'onEnviar']), 'fas:rocket #ffffff');
        $this->btn_onenviar = $btn_onenviar;
        $btn_onenviar->addStyleClass('btn-primary'); 

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        if(empty($param['target_container']))
        {
            $container->add(TBreadCrumb::create(["Gerencial","Envio de e-mail em lote"]));
        }
        $container->add($this->form);

        parent::add($container);

    }

    public function onEnviar($param = null) 
    {
        try
        {
            TTransaction::open('biblioteca');

            $this->form->validate();

            $data = $this->form->getData();

            if (empty($data->usuarios) && empty($data->categorias))
            {
                throw new Exception('Informe usuários ou categorias para enviar o e-mail');
            }

            TTransaction::open('permission');
            $preferences = SystemPreference::getAllPreferences();
            TTransaction::close();

            if (empty($preferences['mail_from']) || empty($preferences['smtp_auth']) || empty($preferences['smtp_user']) || empty($preferences['smtp_pass']) || empty($preferences['smtp_port']) || empty($preferences['smtp_host']))
            {
                throw new Exception('Preecha as configurações de e-mail');
            }

            $criteria = new TCriteria;
            $criteria->add(new TFilter('ativo', '=', 'T'));
            $criteria->add(new TFilter('dt_expiracao', '<=', date('Y-m-d')));

            if ($data->usuarios)
            {
                $criteria->add(new TFilter('id', 'in', $data->usuarios));
            }

            if ($data->categorias)
            {
                $criteria->add(new TFilter('categoria_id', 'in', $data->categorias));
            }

            $emails = Usuario::getIndexedArray('email', 'email', $criteria);

            if (empty($emails))
            {
                throw new Exception('Nenhume e-mail enviado!');
            }

            TTransaction::close();

            $success = [];
            $erros = [];
            foreach ($emails as $email)
            {
                try
                {
                    MailService::send($email, $data->subject, $data->body, 'html');
                    $success[] = $email;
                }
                catch(Exception $e)
                {
                    $erros[] = $email;
                }
            }

            $message = '<b>' . count($success) . ' e-mails enviados com sucesso</b><br/><br/>';
            $message .= count($erros) . ' e-mails não enviados:<br/>' . implode('<br/>', $erros);

            new TMessage('info', $message);
        }
        catch (Exception $e)
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    }

    public function onShow($param = null)
    {               

    } 

}

