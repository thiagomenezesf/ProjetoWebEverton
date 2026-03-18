<?php

namespace App\Model;

class AlunosModel
{
    private $id;
    private $nome;
    private $senha;
    private $data_cadastro;

    
    public function __set($nome, $valor)
    {
        $this->$nome = $valor;
    }

    public function __get($nome)
    {
        return $this->$nome;
    }
}
