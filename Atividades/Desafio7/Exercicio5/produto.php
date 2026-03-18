<?php
/**
 * CLASSE PRODUTO
 * Responsável pelo controle de estoque e movimentações
 */
class Produto {
    
    // Propriedades Privadas (Encapsulamento)
    private $nome;
    private $quantidade;
    private $valorUnitario;
    private $historicoMovimentacoes;

    /**
     * Construtor da Classe
     */
    public function __construct($nome, $quantidade, $valorUnitario) {
        $this->nome = $nome;
        $this->quantidade = intval($quantidade);
        $this->valorUnitario = floatval($valorUnitario);
        $this->historicoMovimentacoes = [];
        
        // Registra entrada inicial
        $this->registrarMovimentacao('Entrada Inicial', $this->quantidade);
    }

    /**
     * Método privado para registrar movimentações no histórico
     */
    private function registrarMovimentacao($tipo, $quantidade) {
        $this->historicoMovimentacoes[] = [
            'data' => date('d/m/Y H:i'),
            'tipo' => $tipo,
            'quantidade' => $quantidade
        ];
    }

    /**
     * Realiza entrada de produtos no estoque
     * Retorna array com sucesso e mensagem
     */
    public function entradaEstoque($quantidade) {
        if ($quantidade <= 0) {
            return ['sucesso' => false, 'mensagem' => '⚠️ Quantidade deve ser maior que 0!'];
        }
        
        $this->quantidade += intval($quantidade);
        $this->registrarMovimentacao('Entrada', $quantidade);
        
        return ['sucesso' => true, 'mensagem' => '✅ Entrada realizada com sucesso!'];
    }

    /**
     * Realiza saída de produtos do estoque
     * Retorna array com sucesso e mensagem
     */
    public function saidaEstoque($quantidade) {
        if ($quantidade <= 0) {
            return ['sucesso' => false, 'mensagem' => '⚠️ Quantidade deve ser maior que 0!'];
        }
        
        if ($quantidade > $this->quantidade) {
            return ['sucesso' => false, 'mensagem' => '❌ Estoque insuficiente! Disponível: ' . $this->quantidade];
        }
        
        $this->quantidade -= intval($quantidade);
        $this->registrarMovimentacao('Saída', $quantidade);
        
        return ['sucesso' => true, 'mensagem' => '✅ Saída realizada com sucesso!'];
    }

    /**
     * Consulta o valor total em estoque (quantidade × valor unitário)
     */
    public function getValorTotalEstoque() {
        return $this->quantidade * $this->valorUnitario;
    }

    /**
     * Verifica se o estoque está baixo (menos de 10 unidades)
     */
    public function isEstoqueBaixo() {
        return $this->quantidade < 10;
    }

    // Getters para acesso aos dados
    public function getNome() {
        return $this->nome;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function getValorUnitario() {
        return $this->valorUnitario;
    }

    public function getHistorico() {
        return $this->historicoMovimentacoes;
    }
}
?>