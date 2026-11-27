<?php

class Produto
{
    public $id;
    public $nome;
    public $preco;
    public $estoque;

    public function __construct($id, $nome, $preco, $estoque)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }
}


?>