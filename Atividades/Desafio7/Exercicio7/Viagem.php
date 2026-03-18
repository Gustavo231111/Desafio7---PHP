<?php
/**
 * CLASSE VIAGEM
 * Responsável por cálculos de planejamento e custos de viagem
 */
class Viagem {
    
    // Propriedades Privadas (Encapsulamento)
    private $origem;
    private $destino;
    private $distanciaKm;
    private $tempoHoras;
    private $consumoVeiculo; // km por litro
    private $precoCombustivel;

    /**
     * Construtor da Classe
     */
    public function __construct($origem, $destino, $distanciaKm, $tempoHoras, $consumoVeiculo, $precoCombustivel) {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->distanciaKm = floatval($distanciaKm);
        $this->tempoHoras = floatval($tempoHoras);
        $this->consumoVeiculo = floatval($consumoVeiculo);
        $this->precoCombustivel = floatval($precoCombustivel);
    }

    /**
     * Calcula a velocidade média da viagem (km/h)
     * Método reutilizável por outros cálculos
     */
    public function calcularVelocidadeMedia() {
        if ($this->tempoHoras <= 0) {
            return 0;
        }
        return $this->distanciaKm / $this->tempoHoras;
    }

    /**
     * Calcula o consumo estimado de combustível (litros)
     * Reutiliza a distância para o cálculo
     */
    public function calcularConsumoEstimado() {
        if ($this->consumoVeiculo <= 0) {
            return 0;
        }
        return $this->distanciaKm / $this->consumoVeiculo;
    }

    /**
     * Calcula o custo total da viagem com combustível
     * Reutiliza o método de consumo estimado
     */
    public function calcularCustoViagem() {
        $litrosNecessarios = $this->calcularConsumoEstimado();
        return $litrosNecessarios * $this->precoCombustivel;
    }

    /**
     * Calcula o custo por quilômetro rodado
     */
    public function calcularCustoPorKm() {
        if ($this->distanciaKm <= 0) {
            return 0;
        }
        return $this->calcularCustoViagem() / $this->distanciaKm;
    }

    /**
     * Estima o tempo de viagem formatado (horas e minutos)
     */
    public function getTempoFormatado() {
        $horas = floor($this->tempoHoras);
        $minutos = round(($this->tempoHoras - $horas) * 60);
        return "{$horas}h {$minutos}min";
    }

    // Getters para acesso aos dados
    public function getOrigem() { return $this->origem; }
    public function getDestino() { return $this->destino; }
    public function getDistanciaKm() { return $this->distanciaKm; }
    public function getConsumoVeiculo() { return $this->consumoVeiculo; }
    public function getPrecoCombustivel() { return $this->precoCombustivel; }
}
?>