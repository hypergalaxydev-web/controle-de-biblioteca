<?php

class Assunto extends TRecord
{
    const TABLENAME  = 'assunto';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
            
    }

    /**
     * Method getLivroAssuntos
     */
    public function getLivroAssuntos()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('assunto_id', '=', $this->id));
        return LivroAssunto::getObjects( $criteria );
    }

    public function set_livro_assunto_livro_to_string($livro_assunto_livro_to_string)
    {
        if(is_array($livro_assunto_livro_to_string))
        {
            $values = Livro::where('id', 'in', $livro_assunto_livro_to_string)->getIndexedArray('titulo', 'titulo');
            $this->livro_assunto_livro_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_assunto_livro_to_string = $livro_assunto_livro_to_string;
        }

        $this->vdata['livro_assunto_livro_to_string'] = $this->livro_assunto_livro_to_string;
    }

    public function get_livro_assunto_livro_to_string()
    {
        if(!empty($this->livro_assunto_livro_to_string))
        {
            return $this->livro_assunto_livro_to_string;
        }
    
        $values = LivroAssunto::where('assunto_id', '=', $this->id)->getIndexedArray('livro_id','{livro->titulo}');
        return implode(', ', $values);
    }

    public function set_livro_assunto_assunto_to_string($livro_assunto_assunto_to_string)
    {
        if(is_array($livro_assunto_assunto_to_string))
        {
            $values = Assunto::where('id', 'in', $livro_assunto_assunto_to_string)->getIndexedArray('nome', 'nome');
            $this->livro_assunto_assunto_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_assunto_assunto_to_string = $livro_assunto_assunto_to_string;
        }

        $this->vdata['livro_assunto_assunto_to_string'] = $this->livro_assunto_assunto_to_string;
    }

    public function get_livro_assunto_assunto_to_string()
    {
        if(!empty($this->livro_assunto_assunto_to_string))
        {
            return $this->livro_assunto_assunto_to_string;
        }
    
        $values = LivroAssunto::where('assunto_id', '=', $this->id)->getIndexedArray('assunto_id','{assunto->nome}');
        return implode(', ', $values);
    }

    
}

