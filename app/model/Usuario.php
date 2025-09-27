<?php

class Usuario extends TRecord
{
    const TABLENAME  = 'usuario';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $categoria;
    private $cidade;

    const SYSTEM_USER_ID = 3;
        

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
        parent::addAttribute('dt_nascimento');
        parent::addAttribute('endereco');
        parent::addAttribute('cidade_id');
        parent::addAttribute('telefone');
        parent::addAttribute('email');
        parent::addAttribute('login');
        parent::addAttribute('password');
        parent::addAttribute('categoria_id');
        parent::addAttribute('dt_registro');
        parent::addAttribute('dt_expiracao');
        parent::addAttribute('ativo');
        parent::addAttribute('mes_registro');
        parent::addAttribute('ano_registro');
        parent::addAttribute('mes_ano_registro');
    
    }

    /**
     * Method set_categoria
     * Sample of usage: $var->categoria = $object;
     * @param $object Instance of Categoria
     */
    public function set_categoria(Categoria $object)
    {
        $this->categoria = $object;
        $this->categoria_id = $object->id;
    }

    /**
     * Method get_categoria
     * Sample of usage: $var->categoria->attribute;
     * @returns Categoria instance
     */
    public function get_categoria()
    {
    
        // loads the associated object
        if (empty($this->categoria))
            $this->categoria = new Categoria($this->categoria_id);
    
        // returns the associated object
        return $this->categoria;
    }
    /**
     * Method set_cidade
     * Sample of usage: $var->cidade = $object;
     * @param $object Instance of Cidade
     */
    public function set_cidade(Cidade $object)
    {
        $this->cidade = $object;
        $this->cidade_id = $object->id;
    }

    /**
     * Method get_cidade
     * Sample of usage: $var->cidade->attribute;
     * @returns Cidade instance
     */
    public function get_cidade()
    {
    
        // loads the associated object
        if (empty($this->cidade))
            $this->cidade = new Cidade($this->cidade_id);
    
        // returns the associated object
        return $this->cidade;
    }

    /**
     * Method getRetiradas
     */
    public function getRetiradas()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('usuario_id', '=', $this->id));
        return Retirada::getObjects( $criteria );
    }

    public function set_retirada_usuario_to_string($retirada_usuario_to_string)
    {
        if(is_array($retirada_usuario_to_string))
        {
            $values = Usuario::where('id', 'in', $retirada_usuario_to_string)->getIndexedArray('nome', 'nome');
            $this->retirada_usuario_to_string = implode(', ', $values);
        }
        else
        {
            $this->retirada_usuario_to_string = $retirada_usuario_to_string;
        }

        $this->vdata['retirada_usuario_to_string'] = $this->retirada_usuario_to_string;
    }

    public function get_retirada_usuario_to_string()
    {
        if(!empty($this->retirada_usuario_to_string))
        {
            return $this->retirada_usuario_to_string;
        }
    
        $values = Retirada::where('usuario_id', '=', $this->id)->getIndexedArray('usuario_id','{usuario->nome}');
        return implode(', ', $values);
    }

    public function onBeforeStore($object)
    {
        if (empty($object->dt_registro))
        {
            $this->dt_registro = date('Y-m-d');
        }
    
        $object->ano_registro = date('Y', strtotime($object->dt_registro));
        $object->mes_registro = date('m', strtotime($object->dt_registro));
        $object->mes_ano_registro = date('Ym', strtotime($object->dt_registro));
    }
    
}

