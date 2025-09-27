<?php

class Cidade extends TRecord
{
    const TABLENAME  = 'cidade';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $estado;

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
        parent::addAttribute('estado_id');
            
    }

    /**
     * Method set_estado
     * Sample of usage: $var->estado = $object;
     * @param $object Instance of Estado
     */
    public function set_estado(Estado $object)
    {
        $this->estado = $object;
        $this->estado_id = $object->id;
    }

    /**
     * Method get_estado
     * Sample of usage: $var->estado->attribute;
     * @returns Estado instance
     */
    public function get_estado()
    {
    
        // loads the associated object
        if (empty($this->estado))
            $this->estado = new Estado($this->estado_id);
    
        // returns the associated object
        return $this->estado;
    }

    /**
     * Method getUsuarios
     */
    public function getUsuarios()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('cidade_id', '=', $this->id));
        return Usuario::getObjects( $criteria );
    }

    public function set_usuario_cidade_to_string($usuario_cidade_to_string)
    {
        if(is_array($usuario_cidade_to_string))
        {
            $values = Cidade::where('id', 'in', $usuario_cidade_to_string)->getIndexedArray('nome', 'nome');
            $this->usuario_cidade_to_string = implode(', ', $values);
        }
        else
        {
            $this->usuario_cidade_to_string = $usuario_cidade_to_string;
        }

        $this->vdata['usuario_cidade_to_string'] = $this->usuario_cidade_to_string;
    }

    public function get_usuario_cidade_to_string()
    {
        if(!empty($this->usuario_cidade_to_string))
        {
            return $this->usuario_cidade_to_string;
        }
    
        $values = Usuario::where('cidade_id', '=', $this->id)->getIndexedArray('cidade_id','{cidade->nome}');
        return implode(', ', $values);
    }

    public function set_usuario_categoria_to_string($usuario_categoria_to_string)
    {
        if(is_array($usuario_categoria_to_string))
        {
            $values = Categoria::where('id', 'in', $usuario_categoria_to_string)->getIndexedArray('descricao', 'descricao');
            $this->usuario_categoria_to_string = implode(', ', $values);
        }
        else
        {
            $this->usuario_categoria_to_string = $usuario_categoria_to_string;
        }

        $this->vdata['usuario_categoria_to_string'] = $this->usuario_categoria_to_string;
    }

    public function get_usuario_categoria_to_string()
    {
        if(!empty($this->usuario_categoria_to_string))
        {
            return $this->usuario_categoria_to_string;
        }
    
        $values = Usuario::where('cidade_id', '=', $this->id)->getIndexedArray('categoria_id','{categoria->descricao}');
        return implode(', ', $values);
    }

    
}

