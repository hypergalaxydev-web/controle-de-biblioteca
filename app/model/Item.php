<?php

class Item extends TRecord
{
    const TABLENAME  = 'item';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $livro;
    private $estado;

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('livro_id');
        parent::addAttribute('estado_id');
        parent::addAttribute('barcode');
        parent::addAttribute('dt_aquisicao');
        parent::addAttribute('custo');
        parent::addAttribute('notas');
            
    }

    /**
     * Method set_livro
     * Sample of usage: $var->livro = $object;
     * @param $object Instance of Livro
     */
    public function set_livro(Livro $object)
    {
        $this->livro = $object;
        $this->livro_id = $object->id;
    }

    /**
     * Method get_livro
     * Sample of usage: $var->livro->attribute;
     * @returns Livro instance
     */
    public function get_livro()
    {
    
        // loads the associated object
        if (empty($this->livro))
            $this->livro = new Livro($this->livro_id);
    
        // returns the associated object
        return $this->livro;
    }
    /**
     * Method set_estado_item
     * Sample of usage: $var->estado_item = $object;
     * @param $object Instance of EstadoItem
     */
    public function set_estado(EstadoItem $object)
    {
        $this->estado = $object;
        $this->estado_id = $object->id;
    }

    /**
     * Method get_estado
     * Sample of usage: $var->estado->attribute;
     * @returns EstadoItem instance
     */
    public function get_estado()
    {
    
        // loads the associated object
        if (empty($this->estado))
            $this->estado = new EstadoItem($this->estado_id);
    
        // returns the associated object
        return $this->estado;
    }

    /**
     * Method getItemRetiradas
     */
    public function getItemRetiradas()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('item_id', '=', $this->id));
        return ItemRetirada::getObjects( $criteria );
    }

    public function set_item_retirada_item_to_string($item_retirada_item_to_string)
    {
        if(is_array($item_retirada_item_to_string))
        {
            $values = Item::where('id', 'in', $item_retirada_item_to_string)->getIndexedArray('id', 'id');
            $this->item_retirada_item_to_string = implode(', ', $values);
        }
        else
        {
            $this->item_retirada_item_to_string = $item_retirada_item_to_string;
        }

        $this->vdata['item_retirada_item_to_string'] = $this->item_retirada_item_to_string;
    }

    public function get_item_retirada_item_to_string()
    {
        if(!empty($this->item_retirada_item_to_string))
        {
            return $this->item_retirada_item_to_string;
        }
    
        $values = ItemRetirada::where('item_id', '=', $this->id)->getIndexedArray('item_id','{item->id}');
        return implode(', ', $values);
    }

    public function set_item_retirada_retirada_to_string($item_retirada_retirada_to_string)
    {
        if(is_array($item_retirada_retirada_to_string))
        {
            $values = Retirada::where('id', 'in', $item_retirada_retirada_to_string)->getIndexedArray('id', 'id');
            $this->item_retirada_retirada_to_string = implode(', ', $values);
        }
        else
        {
            $this->item_retirada_retirada_to_string = $item_retirada_retirada_to_string;
        }

        $this->vdata['item_retirada_retirada_to_string'] = $this->item_retirada_retirada_to_string;
    }

    public function get_item_retirada_retirada_to_string()
    {
        if(!empty($this->item_retirada_retirada_to_string))
        {
            return $this->item_retirada_retirada_to_string;
        }
    
        $values = ItemRetirada::where('item_id', '=', $this->id)->getIndexedArray('retirada_id','{retirada->id}');
        return implode(', ', $values);
    }

    
}

