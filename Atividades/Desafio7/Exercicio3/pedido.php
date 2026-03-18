<?php
/**
 * CLASSE PEDIDO
 * Responsável por todos os cálculos de um pedido de venda
 */
class Pedido {
    
    // Propriedades Privadas (Encapsulamento)
    private $produto;
    private $quantidade;
    private $precoUnitario;
    private $tipoCliente;

    /**
     * Construtor da Classe
     */
    public function __construct($produto, $quantidade, $precoUnitario, $tipoCliente) {
        $this->produto = $produto;
        $this->quantidade = floatval($quantidade);
        $this->precoUnitario = floatval($precoUnitario);
        $this->tipoCliente = $tipoCliente;
    }

    /**
     * Calcula o total bruto (sem descontos ou impostos)
     */
    public function calcularTotalBruto() {
        return $this->quantidade * $this->precoUnitario;
    }

    /**
     * Calcula o desconto baseado no tipo de cliente
     * Premium = 10% | Normal = 0%
     */
    public function calcularDesconto() {
        $totalBruto = $this->calcularTotalBruto();
        
        if ($this->tipoCliente === 'premium') {
            return $totalBruto * 0.10;
        }
        return 0;
    }

    /**
     * Calcula o imposto de 8% sobre o valor após desconto
     */
    public function calcularImposto() {
        $totalComDesconto = $this->calcularTotalBruto() - $this->calcularDesconto();
        return $totalComDesconto * 0.08;
    }

    /**
     * Calcula o total final da venda
     */
    public function calcularTotalFinal() {
        $bruto = $this->calcularTotalBruto();
        $desconto = $this->calcularDesconto();
        $imposto = $this->calcularImposto();
        
        return ($bruto - $desconto) + $imposto;
    }

    // Getters para acesso aos dados
    public function getProduto() {
        return $this->produto;
    }

    public function getTipoCliente() {
        return ucfirst($this->tipoCliente);
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function getPrecoUnitario() {
        return $this->precoUnitario;
    }
}
?>