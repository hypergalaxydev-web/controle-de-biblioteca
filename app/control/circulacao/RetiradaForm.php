<?php

class RetiradaForm extends TPage
{
    protected $form;
    private $formFields = [];
    private static $database = 'biblioteca';
    private static $activeRecord = 'Retirada';
    private static $primaryKey = 'id';
    private static $formName = 'form_RetiradaForm';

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
        $this->form->setFormTitle("Retirar");

        $criteria_usuario_id = new TCriteria();
        $criteria_livro_item_id = new TCriteria();

        $filterVar = 'T';
        $criteria_usuario_id->add(new TFilter('ativo', '=', $filterVar)); 
        $filterVar = date('Y-m-d');
        $criteria_usuario_id->add(new TFilter('dt_expiracao', '>=', $filterVar)); 
        $filterVar = EstadoItem::DISPONIVEL;
        $criteria_livro_item_id->add(new TFilter('estado_id', '=', $filterVar)); 

        $usuario_id = new TDBUniqueSearch('usuario_id', 'biblioteca', 'Usuario', 'id', 'nome','nome asc' , $criteria_usuario_id );
        $dt_emprestimo = new TDate('dt_emprestimo');
        $dt_vencimento = new TDate('dt_vencimento');
        $livro_item_id = new TDBCombo('livro_item_id[]', 'biblioteca', 'Item', 'id', '{barcode} - {livro->titulo}','id asc' , $criteria_livro_item_id );
        $livro_item_autor = new TEntry('livro_item_autor[]');
        $livro_item_editora = new TEntry('livro_item_editora[]');
        $livro_item_edicao = new TEntry('livro_item_edicao[]');
        $this->fieldList_retirada = new TFieldList();

        $this->fieldList_retirada->addField(new TLabel("Livro", null, '14px', null), $livro_item_id, ['width' => '40%']);
        $this->fieldList_retirada->addField(new TLabel("Autor", null, '14px', null), $livro_item_autor, ['width' => '20%']);
        $this->fieldList_retirada->addField(new TLabel("Editora", null, '14px', null), $livro_item_editora, ['width' => '20%']);
        $this->fieldList_retirada->addField(new TLabel("Edição", null, '14px', null), $livro_item_edicao, ['width' => '20%']);

        $this->fieldList_retirada->width = '100%';
        $this->fieldList_retirada->name = 'fieldList_retirada';

        $this->criteria_fieldList_retirada = new TCriteria();
        $this->default_item_fieldList_retirada = new stdClass();

        $this->form->addField($livro_item_id);
        $this->form->addField($livro_item_autor);
        $this->form->addField($livro_item_editora);
        $this->form->addField($livro_item_edicao);

        $this->fieldList_retirada->setRemoveAction(null, 'fas:times #dd5a43', "Excluír");

        $livro_item_id->setChangeAction(new TAction([$this,'onChangeItem']));

        $usuario_id->addValidation("Membro", new TRequiredValidator()); 
        $dt_emprestimo->addValidation("Data do emprestimo", new TRequiredValidator()); 
        $dt_vencimento->addValidation("Data do vencimento", new TRequiredValidator()); 
        $livro_item_id->addValidation("Livro", new TRequiredListValidator()); 

        $usuario_id->setMinLength(2);
        $usuario_id->setFilterColumns(["email","login","nome"]);
        $livro_item_id->enableSearch();
        $dt_emprestimo->setValue(date('d/m/Y'));
        $dt_vencimento->setValue(date('d/m/Y', strtotime ( '+7 day')));

        $dt_emprestimo->setDatabaseMask('yyyy-mm-dd');
        $dt_vencimento->setDatabaseMask('yyyy-mm-dd');

        $usuario_id->setMask('{nome}');
        $dt_emprestimo->setMask('dd/mm/yyyy');
        $dt_vencimento->setMask('dd/mm/yyyy');

        $livro_item_autor->setEditable(false);
        $livro_item_edicao->setEditable(false);
        $livro_item_editora->setEditable(false);

        $usuario_id->setSize('100%');
        $dt_emprestimo->setSize('100%');
        $dt_vencimento->setSize('100%');
        $livro_item_id->setSize('100%');
        $livro_item_autor->setSize('100%');
        $livro_item_edicao->setSize('100%');
        $livro_item_editora->setSize('100%');

        $row1 = $this->form->addFields([new TLabel("Usuário:", '#ff0000', '14px', null, '100%'),$usuario_id],[new TLabel("Data do emprestimo:", '#ff0000', '14px', null, '100%'),$dt_emprestimo],[new TLabel("Data do vencimento:", '#ff0000', '14px', null, '100%'),$dt_vencimento]);
        $row1->layout = ['col-sm-6',' col-sm-3',' col-sm-3'];

        $row2 = $this->form->addFields([$this->fieldList_retirada]);
        $row2->layout = [' col-sm-12'];

        // create the form actions
        $btn_onsave = $this->form->addAction("Retirar", new TAction([$this, 'onSave'],['static' => 1]), 'fas:play #ffffff');
        $this->btn_onsave = $btn_onsave;
        $btn_onsave->addStyleClass('btn-success'); 

        $btn_onclear = $this->form->addAction("Limpar formulário", new TAction([$this, 'onClear']), 'fas:eraser #dd5a43');
        $this->btn_onclear = $btn_onclear;

        // vertical box container
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->class = 'form-container';
        if(empty($param['target_container']))
        {
            $container->add(TBreadCrumb::create(["Circulação","Retirar"]));
        }
        $container->add($this->form);

        parent::add($container);

    }

    public static function onChangeItem($param = null) 
    {
        try 
        {
            TTransaction::open(self::$database);

            $input_id = $param['_field_id'];
            $barcode = $param['_field_value'];
            $input_pieces = explode('_', $input_id);
            $unique_id = end($input_pieces);

            if ($barcode)
            {
                $item = Item::find($barcode);

                $response = new stdClass;
                $response->{'livro_item_autor_'.$unique_id} = $item->livro->autor->nome;
                $response->{'livro_item_editora_'.$unique_id} = $item->livro->editora->nome;
                $response->{'livro_item_edicao_'.$unique_id} = $item->livro->edicao;

                TForm::sendData(self::$formName, $response);
            }

            TTransaction::close();

        }
        catch (Exception $e) 
        {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());    
        }
    }

    public function onSave($param = null) 
    {
  try
        {
      TTransaction::open(self::$database); // open a transaction

            if (empty($param['confirm']))
            {
          $this->form->validate();
                $data = $this->form->getData();

                $this->form->setData($data);
                // Guarda dados na sessão
                TSession::setValue(__CLASS__.'data', $data);

                $form = new BootstrapFormBuilder;
                $form->setFieldSizes('100%');
                $login = new TEntry('login');
                $pass  = new TPassword('password');
                $form->addFields( [new TLabel('Login'), $login]);
                $form->addFields( [new TLabel('Password'), $pass]);

                $param['confirm'] = 1;
                $form->addAction('Validar', new TAction([$this, 'onSave'], $param), 'fa:sign-in-alt green');

                return new TInputDialog('Autenticar', $form);
            }
            else
            {
    $data = TSession::getValue(__CLASS__.'data');

                $usuario = Usuario::find($data->usuario_id);

                if ($usuario->login != $param['login'] || $usuario->password != $param['password'])
                {
        throw new Exception('Login ou senha errados');
                }
            }

            $object = new Retirada(); // create an empty object 

            $object->fromArray( (array) $data); // load the object with data

            $object->store(); // save the object 

            if ($data->livro_item_id)
            {
                foreach ($data->livro_item_id as $item_id)
                {
                    $item = new ItemRetirada;
                    $item->item_id = $item_id;

                    if ($item->item->estado_id != EstadoItem::DISPONIVEL)
                    {
                        throw new Exception("O livro {$item->item->livro->titulo} não está disponivel para retirada!");
                    }

                    $item->retirada_id = $object->id;
                    $item->store();

                    $item->item->estado_id = EstadoItem::RETIRADO;
                    $item->item->store();
                }
            }

            // get the generated {PRIMARY_KEY}
            $data->id = $object->id; 

            $this->form->setData($data); // fill form data
            TTransaction::close(); // close the transaction

            $messageAction = new TAction([$this, 'onShow']);

            new TMessage('info', "Registro salvo", $messageAction); 

            $this->form->clear();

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

                $object = new Retirada($key); // instantiates the Active Record 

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

        $this->fieldList_retirada->addHeader();
        $this->fieldList_retirada->addDetail($this->default_item_fieldList_retirada);

        $this->fieldList_retirada->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

    }

    public function onShow($param = null)
    {
        $this->fieldList_retirada->addHeader();
        $this->fieldList_retirada->addDetail($this->default_item_fieldList_retirada);

        $this->fieldList_retirada->addCloneAction(null, 'fas:plus #69aa46', "Clonar");

    } 

    public static function getFormName()
    {
        return self::$formName;
    }

}

