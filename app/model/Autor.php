<?php

class Autor extends TRecord
{
    const TABLENAME  = 'autor';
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
     * Method getLivros
     */
    public function getLivros()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('autor_id', '=', $this->id));
        return Livro::getObjects( $criteria );
    }
    /**
     * Method getLivroAutors
     */
    public function getLivroAutors()
    {
        $criteria = new TCriteria;
        $criteria->add(new TFilter('autor_id', '=', $this->id));
        return LivroAutor::getObjects( $criteria );
    }

    public function set_livro_colecao_to_string($livro_colecao_to_string)
    {
        if(is_array($livro_colecao_to_string))
        {
            $values = Colecao::where('id', 'in', $livro_colecao_to_string)->getIndexedArray('descricao', 'descricao');
            $this->livro_colecao_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_colecao_to_string = $livro_colecao_to_string;
        }

        $this->vdata['livro_colecao_to_string'] = $this->livro_colecao_to_string;
    }

    public function get_livro_colecao_to_string()
    {
        if(!empty($this->livro_colecao_to_string))
        {
            return $this->livro_colecao_to_string;
        }
    
        $values = Livro::where('autor_id', '=', $this->id)->getIndexedArray('colecao_id','{colecao->descricao}');
        return implode(', ', $values);
    }

    public function set_livro_autor_to_string($livro_autor_to_string)
    {
        if(is_array($livro_autor_to_string))
        {
            $values = Autor::where('id', 'in', $livro_autor_to_string)->getIndexedArray('nome', 'nome');
            $this->livro_autor_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_autor_to_string = $livro_autor_to_string;
        }

        $this->vdata['livro_autor_to_string'] = $this->livro_autor_to_string;
    }

    public function get_livro_autor_to_string()
    {
        if(!empty($this->livro_autor_to_string))
        {
            return $this->livro_autor_to_string;
        }
    
        $values = Livro::where('autor_id', '=', $this->id)->getIndexedArray('autor_id','{autor->nome}');
        return implode(', ', $values);
    }

    public function set_livro_classificacao_to_string($livro_classificacao_to_string)
    {
        if(is_array($livro_classificacao_to_string))
        {
            $values = Classificacao::where('id', 'in', $livro_classificacao_to_string)->getIndexedArray('descricao', 'descricao');
            $this->livro_classificacao_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_classificacao_to_string = $livro_classificacao_to_string;
        }

        $this->vdata['livro_classificacao_to_string'] = $this->livro_classificacao_to_string;
    }

    public function get_livro_classificacao_to_string()
    {
        if(!empty($this->livro_classificacao_to_string))
        {
            return $this->livro_classificacao_to_string;
        }
    
        $values = Livro::where('autor_id', '=', $this->id)->getIndexedArray('classificacao_id','{classificacao->descricao}');
        return implode(', ', $values);
    }

    public function set_livro_editora_to_string($livro_editora_to_string)
    {
        if(is_array($livro_editora_to_string))
        {
            $values = Editora::where('id', 'in', $livro_editora_to_string)->getIndexedArray('nome', 'nome');
            $this->livro_editora_to_string = implode(', ', $values);
        }
        else
        {
            $this->livro_editora_to_string = $livro_editora_to_string;
        }

        $this->vdata['livro_editora_to_string'] = $this->livro_editora_to_string;
    }

    public function get_livro_editora_to_string()
    {
        if(!empty($this->livro_editora_to_string))
        {
            return $this->livro_editora_to_string;
        }
    
        $values = Livro::where('autor_id', '=', $this->id)->getIndexedArray('editora_id','{editora->nome}');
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
    
        $values = LivroAutor::where('autor_id', '=', $this->id)->getIndexedArray('livro_id','{livro->titulo}');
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
    
        $values = LivroAutor::where('autor_id', '=', $this->id)->getIndexedArray('autor_id','{autor->nome}');
        return implode(', ', $values);
    }

    
}

