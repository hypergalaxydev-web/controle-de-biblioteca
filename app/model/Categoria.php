<?php

class Categoria extends TRecord
{
    const TABLENAME  = 'categoria';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('descricao');
            
    }

    /**
     * Method getUsuarios
     */
    public function getUsuarios()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('categoria_id', '=', $this->id));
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
    
        $values = Usuario::where('categoria_id', '=', $this->id)->getIndexedArray('cidade_id','{cidade->nome}');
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
    
        $values = Usuario::where('categoria_id', '=', $this->id)->getIndexedArray('categoria_id','{categoria->descricao}');
        return implode(', ', $values);
    }

    
}

