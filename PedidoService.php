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

    public function fazerPedido($itens, $forma_pagamento)
    {
        if (count($itens) == 0) {
            return "Negado: escolha um item.";
        }

        $total = 0;

        // Verificar produtos e calcular o total
        foreach ($itens as $item) {

            $produto = $this->produtos->buscarPorId($item['id']);

            if ($produto == null) {
                return "Negado: produto não encontrado.";
            }

            if ($produto->estoque < $item['quantidade']) {
                return "Negado: estoque insuficiente.";
            }

            $total += $produto->preco * $item['quantidade'];
        }

        // Verificar pedido mínimo
        $minimo = Configuracao::getInstance()->pedidoMinimo;

        if ($total < $minimo) {
            return "Negado: pedido abaixo do mínimo.";
        }

        // Aplicar forma de pagamento
        if ($forma_pagamento == "pix") {
            $pagamento = new forma_pix();
        } elseif ($forma_pagamento == "cartao") {
            $pagamento = new forma_cartao();
        } elseif ($forma_pagamento == "dinheiro") {
            $pagamento = new forma_dinheiro();
        } else {
            return "Negado: forma de pagamento inválida.";
        }

        $total = $pagamento->calcularValorFinal($total);

        // Atualizar estoque
        foreach ($itens as $item) {

            $produto = $this->produtos->buscarPorId($item['id']);

            $novoEstoque = $produto->estoque - $item['quantidade'];

            $this->produtos->atualizarEstoque(
                $item['id'],
                $novoEstoque
            );
        }

        // Criar e salvar pedido
        $pedido = new Pedido($itens, $total, $forma_pagamento);

        $this->pedidos->salvar($pedido);

        return "Pedido aprovado! Total: R$ " . number_format($total, 2, ',', '.');
    }
}
?>