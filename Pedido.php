<?php
class Sabor{
    public $nome;
    public $preco;
    public $estoque;

    public function __construct($nome ,$preco,$estoque){
    $this->nome = $nome;
    $this->preco = $preco;
    $this->estoque = $estoque;
    }

     public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function getEstoque() {
        return $this->estoque;
    }

    public function setEstoque($estoque) {
        $this->estoque = $estoque;
    }
}



?>