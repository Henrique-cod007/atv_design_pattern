<?php
class Sabor{

    public $id;     
    public $nome;
    public $preco;
    public $estoque;

    public function __construct($id,$nome ,$preco,$estoque){
    $this->id = $id;
    $this->nome = $nome;
    $this->preco = $preco;
    $this->estoque = $estoque;
    }

    public function getid(){
        return $this->id;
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