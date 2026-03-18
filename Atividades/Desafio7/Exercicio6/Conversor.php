<?php
/**
 * CLASSE CONVERSOR MOEDA
 * Responsável por conversões entre Real, Dólar e Euro
 */
class ConversorMoeda {
    
    // Propriedades Privadas (Encapsulamento)
    private $valorReal;
    private $moedaDestino;
    private $cotacao;
    private $cotacoesPadrao;

    /**
     * Construtor da Classe
     * Define cotações padrão caso não seja informado
     */
    public function __construct($valorReal, $moedaDestino, $cotacao = null) {
        $this->valorReal = floatval($valorReal);
        $this->moedaDestino = strtoupper($moedaDestino);
        
        // Cotações padrão de referência (simulando API)
        $this->cotacoesPadrao = [
            'USD' => 5.00,  // 1 Dólar = 5 Reais
            'EUR' => 5.50   // 1 Euro = 5.50 Reais
        ];
        
        // Usa cotação informada ou a padrão
        if ($cotacao !== null && $cotacao > 0) {
            $this->cotacao = floatval($cotacao);
        } else {
            $this->cotacao = $this->cotacoesPadrao[$this->moedaDestino] ?? 5.00;
        }
    }

    /**
     * Realiza a conversão de Real para moeda estrangeira
     * Fórmula: Valor em Reais / Cotação = Valor na Moeda Destino
     */
    public function converter() {
        if ($this->valorReal < 0) {
            return null;
        }
        return $this->valorReal / $this->cotacao;
    }

    /**
     * Retorna o símbolo da moeda destino
     */
    public function getSimboloMoeda() {
        switch ($this->moedaDestino) {
            case 'USD':
                return '$';
            case 'EUR':
                return '€';
            default:
                return '?';
        }
    }

    /**
     * Retorna o nome completo da moeda
     */
    public function getNomeMoeda() {
        switch ($this->moedaDestino) {
            case 'USD':
                return 'Dólar Americano';
            case 'EUR':
                return 'Euro';
            default:
                return 'Desconhecida';
        }
    }

    /**
     * Formata o valor convertido para padrão internacional
     */
    public function getValorFormatado() {
        $valorConvertido = $this->converter();
        
        if ($valorConvertido === null) {
            return 'Valor inválido';
        }
        
        // Formatação com 2 casas decimais
        return number_format($valorConvertido, 2, '.', ',');
    }

    // Getters para acesso aos dados
    public function getValorReal() {
        return $this->valorReal;
    }

    public function getMoedaDestino() {
        return $this->moedaDestino;
    }

    public function getCotacao() {
        return $this->cotacao;
    }

    /**
     * Retorna cotação atual do mercado (simulada)
     */
    public static function getCotacoesMercado() {
        return [
            'USD' => 5.00,
            'EUR' => 5.50,
            'GBP' => 6.20
        ];
    }
}
?>