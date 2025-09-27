<?php

class Livro extends TRecord
{
    const TABLENAME  = 'livro';
    const PRIMARYKEY = 'id';
    const IDPOLICY   =  'serial'; // {max, serial}

    private $colecao;
    private $autor;
    private $classificacao;
    private $editora;

    

    /**
     * Constructor method
     */
    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('titulo');
        parent::addAttribute('isbn');
        parent::addAttribute('colecao_id');
        parent::addAttribute('autor_id');
        parent::addAttribute('numero_chamada');
        parent::addAttribute('edicao');
        parent::addAttribute('volume');
        parent::addAttribute('classificacao_id');
        parent::addAttribute('editora_id');
        parent::addAttribute('publicacao_local');
        parent::addAttribute('publicacao_data');
        parent::addAttribute('resumo');
        parent::addAttribute('notas');
            
    }

    /**
     * Method set_colecao
     * Sample of usage: $var->colecao = $object;
     * @param $object Instance of Colecao
     */
    public function set_colecao(Colecao $object)
    {
        $this->colecao = $object;
        $this->colecao_id = $object->id;
    }

    /**
     * Method get_colecao
     * Sample of usage: $var->colecao->attribute;
     * @returns Colecao instance
     */
    public function get_colecao()
    {
    
        // loads the associated object
        if (empty($this->colecao))
            $this->colecao = new Colecao($this->colecao_id);
    
        // returns the associated object
        return $this->colecao;
    }
    /**
     * Method set_autor
     * Sample of usage: $var->autor = $object;
     * @param $object Instance of Autor
     */
    public function set_autor(Autor $object)
    {
        $this->autor = $object;
        $this->autor_id = $object->id;
    }

    /**
     * Method get_autor
     * Sample of usage: $var->autor->attribute;
     * @returns Autor instance
     */
    public function get_autor()
    {
    
        // loads the associated object
        if (empty($this->autor))
            $this->autor = new Autor($this->autor_id);
    
        // returns the associated object
        return $this->autor;
    }
    /**
     * Method set_classificacao
     * Sample of usage: $var->classificacao = $object;
     * @param $object Instance of Classificacao
     */
    public function set_classificacao(Classificacao $object)
    {
        $this->classificacao = $object;
        $this->classificacao_id = $object->id;
    }

    /**
     * Method get_classificacao
     * Sample of usage: $var->classificacao->attribute;
     * @returns Classificacao instance
     */
    public function get_classificacao()
    {
    
        // loads the associated object
        if (empty($this->classificacao))
            $this->classificacao = new Classificacao($this->classificacao_id);
    
        // returns the associated object
        return $this->classificacao;
    }
    /**
     * Method set_editora
     * Sample of usage: $var->editora = $object;
     * @param $object Instance of Editora
     */
    public function set_editora(Editora $object)
    {
        $this->editora = $object;
        $this->editora_id = $object->id;
    }

    /**
     * Method get_editora
     * Sample of usage: $var->editora->attribute;
     * @returns Editora instance
     */
    public function get_editora()
    {
    
        // loads the associated object
        if (empty($this->editora))
            $this->editora = new Editora($this->editora_id);
    
        // returns the associated object
        return $this->editora;
    }

    /**
     * Method getItems
     */
    public function getItems()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('livro_id', '=', $this->id));
        return Item::getObjects( $criteria );
    }
    /**
     * Method getLivroAssuntos
     */
    public function getLivroAssuntos()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('livro_id', '=', $this->id));
        return LivroAssunto::getObjects( $criteria );
    }
    /**
     * Method getLivroAutors
     */
    public function getLivroAutors()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('livro_id', '=', $this->id));
        return LivroAutor::getObjects( $criteria );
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
    
        $values = Item::where('livro_id', '=', $this->id)->getIndexedArray('livro_id','{livro->titulo}');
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
    
        $values = Item::where('livro_id', '=', $this->id)->getIndexedArray('estado_id','{estado->descricao}');
        return implode(', ', $values);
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
    
        $values = LivroAssunto::where('livro_id', '=', $this->id)->getIndexedArray('livro_id','{livro->titulo}');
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
    
        $values = LivroAssunto::where('livro_id', '=', $this->id)->getIndexedArray('assunto_id','{assunto->nome}');
        return implode(', ', $values);
    }

    public function set_livro_autor_livro_to_string($livro_autor_livro_to_string)
    {
        if(is_array($livro_autor_livro_to_string))
        {
            $values = Livro::where('id', 'in', $livro_autor_livro_to_string)->getIndexedArray('titulo', 'titulo');
            $this->livro_autor_livro_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_autor_livro_to_string = $livro_autor_livro_to_string;
        }

        $this->vdata['livro_autor_livro_to_string'] = $this->livro_autor_livro_to_string;
    }

    public function get_livro_autor_livro_to_string()
    {
        if(!empty($this->livro_autor_livro_to_string))
        {
            return $this->livro_autor_livro_to_string;
        }
    
        $values = LivroAutor::where('livro_id', '=', $this->id)->getIndexedArray('livro_id','{livro->titulo}');
        return implode(', ', $values);
    }

    public function set_livro_autor_autor_to_string($livro_autor_autor_to_string)
    {
        if(is_array($livro_autor_autor_to_string))
        {
            $values = Autor::where('id', 'in', $livro_autor_autor_to_string)->getIndexedArray('nome', 'nome');
            $this->livro_autor_autor_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_autor_autor_to_string = $livro_autor_autor_to_string;
        }

        $this->vdata['livro_autor_autor_to_string'] = $this->livro_autor_autor_to_string;
    }

    public function get_livro_autor_autor_to_string()
    {
        if(!empty($this->livro_autor_autor_to_string))
        {
            return $this->livro_autor_autor_to_string;
        }
    
        $values = LivroAutor::where('livro_id', '=', $this->id)->getIndexedArray('autor_id','{autor->nome}');
        return implode(', ', $values);
    }

    
}

