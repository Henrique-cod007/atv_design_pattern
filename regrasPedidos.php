<?php

class PedidoService
{
    private $pedidos;
    private $produtos;

    public function __construct($pedidoRepository, $produtoRepository)
    {
        $this->pedidos = $pedidoRepository;
        $this->produtos = $produtoRepository;
    }

public function fazerPedido($itens)
{
$minimo = Configuracao::getInstance()->pedidoMinimo;
if (count($itens) == 0) {
return 'Negado: escolha um item.';
}
$total = 0;
foreach ($itens as $item) {

    $produto = $this->produtos->buscarPorId($item['id']);

    if ($produto == null) {
        return "Negado: produto não encontrado.";
    }

    if ($produto->estoque < $item['quantidade']) {
        return "Negado: estoque insuficiente.";
    }
}
if ($total < $minimo) {
return 'Negado: abaixo do mínimo.';
}

foreach ($itens as $item) {

            $item->estoque -= $item->quantidade;

}

$this->pedidos->salvar($itens);
return 'Pedido feito!';

}
}
?>