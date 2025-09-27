<?php

class Template extends TRecord
{
    const TABLENAME  = 'template';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    const PRAZO_DEVOLUCAO = '1';
    const CONFIRMACAO_DEVOLUCAO = '2';

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('assunto');
        parent::addAttribute('corpo');
            
    }

    
}

