<?php
/**
 * CLASSE CALCULADORA FINANCEIRA
 * Responsável por cálculos de parcelamento com juros compostos
 */
class CalculadoraFinanceira {
    
    // Propriedades Privadas (Encapsulamento)
    private $valorCompra;
    private $numeroParcelas;
    private $taxaJurosMensal; // Em decimal (ex: 0.02 para 2%)

    /**
     * Construtor da Classe
     */
    public function __construct($valorCompra, $numeroParcelas, $taxaJurosMensal) {
        $this->valorCompra = floatval($valorCompra);
        $this->numeroParcelas = intval($numeroParcelas);
        // Converte porcentagem para decimal se necessário
        $this->taxaJurosMensal = floatval($taxaJurosMensal) / 100;
    }

    /**
     * Calcula o fator de juros compostos: (1 + i)^n
     * Método auxiliar reutilizável
     */
    private function calcularFatorJuros() {
        return pow(1 + $this->taxaJurosMensal, $this->numeroParcelas);
    }

    /**
     * Calcula o total a pagar com juros compostos
     * Fórmula: Total = Valor * (1 + juro)^n
     */
    public function calcularTotalAPagar() {
        $fator = $this->calcularFatorJuros();
        return $this->valorCompra * $fator;
    }

    /**
     * Calcula o valor de cada parcela
     * Fórmula: Parcela = Total / Número de Parcelas
     */
    public function calcularValorParcela() {
        if ($this->numeroParcelas <= 0) {
            return 0;
        }
        return $this->calcularTotalAPagar() / $this->numeroParcelas;
    }

    /**
     * Calcula o total de juros pagos
     * Fórmula: Juros = Total a Pagar - Valor Original
     */
    public function calcularJurosPagos() {
        return $this->calcularTotalAPagar() - $this->valorCompra;
    }

    /**
     * Calcula a porcentagem de juros sobre o valor original
     */
    public function getPorcentagemJuros() {
        if ($this->valorCompra <= 0) {
            return 0;
        }
        return ($this->calcularJurosPagos() / $this->valorCompra) * 100;
    }

    // Getters para acesso aos dados
    public function getValorCompra() { return $this->valorCompra; }
    public function getNumeroParcelas() { return $this->numeroParcelas; }
    public function getTaxaJurosMensal() { return $this->taxaJurosMensal * 100; } // Retorna em %
}
?>