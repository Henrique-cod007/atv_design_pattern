<?php


require_once __DIR__ . "/configuracao.php";
require_once __DIR__ . "/Produto.php";
require_once __DIR__ . "/Pedido.php";
require_once __DIR__ . "/ProdRepository.php";
require_once __DIR__ . "/PedidosReposytorio.php";
require_once __DIR__ . "/pix.php";
require_once __DIR__ . "/cartao.php";
require_once __DIR__ . "/dinheiro.php";
require_once __DIR__ . "/regrasPedidos.php";


$produtoRepository = new ProdutoRepository();
$pedidoRepository = new PedidoRepository();


$chocolate = new Produto(1, "Chocolate", 10.00, 20);
$morango = new Produto(2, "Morango", 15.00, 10);

$produtoRepository->salvar($chocolate);
$produtoRepository->salvar($morango);


$regras = new PedidoService($pedidoRepository, $produtoRepository);


$pedidoAprovado = [
    ["id" => 1, "quantidade" => 2],
    ["id" => 2, "quantidade" => 1]
];

echo "<h2>Pedido 1</h2>";
echo htmlspecialchars(
    $regras->fazerPedido($pedidoAprovado, "pix"),
    ENT_QUOTES,
    "UTF-8"
);


$pedidoNegado = [
    ["id" => 1, "quantidade" => 50]
];

echo "<h2>Pedido 2</h2>";
echo htmlspecialchars(
    $regras->fazerPedido($pedidoNegado, "dinheiro"),
    ENT_QUOTES,
    "UTF-8"
);


echo "<h2>Estoque atualizado</h2>";

foreach ([1, 2] as $id) {
    $sabor = $produtoRepository->buscarPorId($id);

    if ($sabor !== null) {
        echo htmlspecialchars($sabor->nome, ENT_QUOTES, "UTF-8")
            . ": " . (int) $sabor->estoque . " unidade(s)<br>";
    }
}


echo "<h2>Pedidos salvos</h2>";

foreach ($pedidoRepository->listarTodos() as $pedido) {
    echo "Total: R$ " . number_format($pedido->total, 2, ",", ".")
        . " — Pagamento: "
        . htmlspecialchars($pedido->forma_pagamento, ENT_QUOTES, "UTF-8")
        . "<br>";
}
?>