<?php

class Retirada extends TRecord
{
    const TABLENAME  = 'retirada';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $usuario;

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('usuario_id');
        parent::addAttribute('dt_emprestimo');
        parent::addAttribute('dt_vencimento');
        parent::addAttribute('ano_emprestimo');
        parent::addAttribute('mes_emprestimo');
        parent::addAttribute('ano_mes_emprestimo');
        parent::addAttribute('ano_vencimento');
        parent::addAttribute('mes_vencimento');
        parent::addAttribute('ano_mes_vencimento');
    
    }

    /**
     * Method set_usuario
     * Sample of usage: $var->usuario = $object;
     * @param $object Instance of Usuario
     */
    public function set_usuario(Usuario $object)
    {
        $this->usuario = $object;
        $this->usuario_id = $object->id;
    }

    /**
     * Method get_usuario
     * Sample of usage: $var->usuario->attribute;
     * @returns Usuario instance
     */
    public function get_usuario()
    {
    
        // loads the associated object
        if (empty($this->usuario))
            $this->usuario = new Usuario($this->usuario_id);
    
        // returns the associated object
        return $this->usuario;
    }

    /**
     * Method getItemRetiradas
     */
    public function getItemRetiradas()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('retirada_id', '=', $this->id));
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
    
        $values = ItemRetirada::where('retirada_id', '=', $this->id)->getIndexedArray('item_id','{item->id}');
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
    
        $values = ItemRetirada::where('retirada_id', '=', $this->id)->getIndexedArray('retirada_id','{retirada->id}');
        return implode(', ', $values);
    }

    public function onBeforeStore($object)
    {
        if (! empty($object->dt_emprestimo))
        {
            $object->ano_emprestimo = date('Y', strtotime($object->dt_emprestimo));
            $object->mes_emprestimo = date('m', strtotime($object->dt_emprestimo));
            $object->ano_mes_emprestimo = date('Ym', strtotime($object->dt_emprestimo));
        }
    
        if (! empty($object->dt_vencimento))
        {
            $object->ano_vencimento = date('Y', strtotime($object->dt_vencimento));
            $object->mes_vencimento = date('m', strtotime($object->dt_vencimento));
            $object->ano_mes_vencimento = date('Ym', strtotime($object->dt_vencimento));
        }
    }

}

