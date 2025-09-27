<?php

class ItemRetirada extends TRecord
{
    const TABLENAME  = 'item_retirada';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $item;
    private $retirada;

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('item_id');
        parent::addAttribute('retirada_id');
        parent::addAttribute('dt_devolucao');
        parent::addAttribute('ano_devolucao');
        parent::addAttribute('mes_devolucao');
        parent::addAttribute('ano_mes_devolucao');
    
    }

    /**
     * Method set_item
     * Sample of usage: $var->item = $object;
     * @param $object Instance of Item
     */
    public function set_item(Item $object)
    {
        $this->item = $object;
        $this->item_id = $object->id;
    }

    /**
     * Method get_item
     * Sample of usage: $var->item->attribute;
     * @returns Item instance
     */
    public function get_item()
    {
    
        // loads the associated object
        if (empty($this->item))
            $this->item = new Item($this->item_id);
    
        // returns the associated object
        return $this->item;
    }
    /**
     * Method set_retirada
     * Sample of usage: $var->retirada = $object;
     * @param $object Instance of Retirada
     */
    public function set_retirada(Retirada $object)
    {
        $this->retirada = $object;
        $this->retirada_id = $object->id;
    }

    /**
     * Method get_retirada
     * Sample of usage: $var->retirada->attribute;
     * @returns Retirada instance
     */
    public function get_retirada()
    {
    
        // loads the associated object
        if (empty($this->retirada))
            $this->retirada = new Retirada($this->retirada_id);
    
        // returns the associated object
        return $this->retirada;
    }

    public function onBeforeStore($object)
    {
        if (! empty($object->dt_devolucao))
        {
            $object->ano_devolucao = date('Y', strtotime($object->dt_devolucao));
            $object->mes_devolucao = date('m', strtotime($object->dt_devolucao));
            $object->ano_mes_devolucao = date('Ym', strtotime($object->dt_devolucao));
        }
    }

}

