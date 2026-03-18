<?php
/**
 * CLASSE CARRO
 * Responsável por cálculos de autonomia, custo e revisão
 */
class Carro {
    
    // Propriedades Privadas (Encapsulamento)
    private $modelo;
    private $combustivel;
    private $capacidadeTanque;
    private $consumoMedio;
    private $precoCombustivel;
    private $kmRodados;
    private $kmParaRevisao;

    /**
     * Construtor da Classe
     */
    public function __construct($modelo, $combustivel, $capacidadeTanque, $consumoMedio, $precoCombustivel, $kmRodados) {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->capacidadeTanque = floatval($capacidadeTanque);
        $this->consumoMedio = floatval($consumoMedio);
        $this->precoCombustivel = floatval($precoCombustivel);
        $this->kmRodados = floatval($kmRodados);
        $this->kmParaRevisao = 10000; // Revisão a cada 10.000 km
    }

    /**
     * Calcula a autonomia máxima do veículo (km que pode rodar com tanque cheio)
     */
    public function calcularAutonomia() {
        return $this->capacidadeTanque * $this->consumoMedio;
    }

    /**
     * Calcula o custo por quilômetro rodado
     */
    public function calcularCustoPorKm() {
        if ($this->consumoMedio <= 0) {
            return 0;
        }
        return $this->precoCombustivel / $this->consumoMedio;
    }

    /**
     * Método auxiliar privado para calcular próxima revisão
     */
    private function calcularProximaRevisao() {
        return ceil($this->kmRodados / $this->kmParaRevisao) * $this->kmParaRevisao;
    }

    /**
     * Verifica se o carro precisa de revisão
     * Retorna array com status e mensagem
     */
    public function verificarRevisao() {
        $proximaRevisao = $this->calcularProximaRevisao();
        
        if ($this->kmRodados >= $proximaRevisao && $this->kmRodados > 0) {
            return [
                'status' => 'vencida',
                'mensagem' => '⚠️ Revisão Vencida!',
                'kmFaltante' => 0
            ];
        } else {
            $kmFaltante = $proximaRevisao - $this->kmRodados;
            return [
                'status' => 'ok',
                'mensagem' => '✅ Em dia',
                'kmFaltante' => $kmFaltante
            ];
        }
    }

    // Getters para acesso aos dados
    public function getModelo() {
        return $this->modelo;
    }

    public function getCombustivel() {
        return ucfirst($this->combustivel);
    }

    public function getCapacidadeTanque() {
        return $this->capacidadeTanque;
    }

    public function getConsumoMedio() {
        return $this->consumoMedio;
    }

    public function getKmRodados() {
        return $this->kmRodados;
    }

    public function getPrecoCombustivel() {
        return $this->precoCombustivel;
    }
}
?>