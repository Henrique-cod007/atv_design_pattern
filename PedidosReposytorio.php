<?php
require_once __DIR__ . "/Pedido.php";
class PedidoRepository
{
private $pedidos = [];
public function salvar($pedido)
{

$this->pedidos[] = $pedido;
return true;
}

public function listarTodos(){
    return $this->pedidos;
}
}
?>