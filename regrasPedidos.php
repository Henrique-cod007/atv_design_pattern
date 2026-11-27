<?php
{
// o construtor recebe o PedidoRepository
public function fazerPedido($itens)
{
$minimo = Configuracao::getInstance()->pedidoMinimo;

if (count($itens) == 0) {
return 'Negado: escolha um item.';
}
$total = 0;
foreach ($itens as $item) {
if (!$item->disponivel) {
return 'Negado: item em falta.';
}
$total += $item->preco;
}
if ($total < $minimo) {
return 'Negado: abaixo do mínimo.';
}
$this->pedidos->salvar($itens);
return 'Pedido feito!';

}
}

?>