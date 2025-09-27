<?php

class EstadoItem extends TRecord
{
    const TABLENAME  = 'estado_item';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    const DISPONIVEL = 1;
    const RETIRADO = 2;
    const PERDIDO = 3;
    const DESCARTADO = 4;
    const PRE_CADASTRO = 5;
    const EM_REVISAO = 6;
    const PRE_LANCAMENTO = 7;
    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('descricao');
        parent::addAttribute('etapa_cadastro');
        parent::addAttribute('ordem');
    
    }

    /**
     * Method getItems
     */
    public function getItems()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('estado_id', '=', $this->id));
        return Item::getObjects( $criteria );
    }

    public function set_item_livro_to_string($item_livro_to_string)
    {
        if(is_array($item_livro_to_string))
        {
            $values = Livro::where('id', 'in', $item_livro_to_string)->getIndexedArray('titulo', 'titulo');
            $this->item_livro_to_string = implode(', ', $values);
        }
        else
        {
            $this->item_livro_to_string = $item_livro_to_string;
        }

        $this->vdata['item_livro_to_string'] = $this->item_livro_to_string;
    }

    public function get_item_livro_to_string()
    {
        if(!empty($this->item_livro_to_string))
        {
            return $this->item_livro_to_string;
        }
    
        $values = Item::where('estado_id', '=', $this->id)->getIndexedArray('livro_id','{livro->titulo}');
        return implode(', ', $values);
    }

    public function set_item_estado_to_string($item_estado_to_string)
    {
        if(is_array($item_estado_to_string))
        {
            $values = EstadoItem::where('id', 'in', $item_estado_to_string)->getIndexedArray('descricao', 'descricao');
            $this->item_estado_to_string = implode(', ', $values);
        }
        else
        {
            $this->item_estado_to_string = $item_estado_to_string;
        }

        $this->vdata['item_estado_to_string'] = $this->item_estado_to_string;
    }

    public function get_item_estado_to_string()
    {
        if(!empty($this->item_estado_to_string))
        {
            return $this->item_estado_to_string;
        }
    
        $values = Item::where('estado_id', '=', $this->id)->getIndexedArray('estado_id','{estado->descricao}');
        return implode(', ', $values);
    }

}

