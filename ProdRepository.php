<?php
class ProdutoRepository
    {
    private $repositorio = [];

    public function salvar($produto)
    {
        $this->repositorio[$produto->id] = $produto;
    }
        public function buscarPorId($id)
    {
        return $this->repositorio[$id] ?? null;
    }
        public function buscarTodos($id)
    {
        return $this->repositorio[$id] = $id; 
    }
    public function atualizarEstoque($id, $novoEstoque)
    {
        if (isset($this->repositorio[$id])) {
            $this->repositorio[$id]->estoque = $novoEstoque;
            return true;
        }
        return false;
    }
    // Excluir
    public function excluir($id)
    {
        if (isset($this->repositorio[$id])) {
            unset($this->repositorio[$id]);
            return true;
        }

        return false;
    }
}
?>