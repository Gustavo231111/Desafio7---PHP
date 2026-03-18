<?php
/**
 * CLASSE PESSOA
 * Responsável por cálculos de IMC e classificação de saúde
 */
class Pessoa {
    
    // Propriedades Privadas (Encapsulamento)
    private $nome;
    private $peso; // em kg
    private $altura; // em metros

    /**
     * Construtor da Classe
     */
    public function __construct($nome, $peso, $altura) {
        $this->nome = $nome;
        $this->peso = floatval($peso);
        $this->altura = floatval($altura);
    }

    /**
     * Calcula o IMC: peso / (altura × altura)
     */
    public function calcularIMC() {
        if ($this->altura <= 0) {
            return 0;
        }
        return $this->peso / ($this->altura * $this->altura);
    }

    /**
     * Classifica o IMC conforme tabela da OMS
     * Retorna array com classificação e cor para interface
     */
    public function classificarIMC() {
        $imc = $this->calcularIMC();
        
        if ($imc < 18.5) {
            return [
                'classificacao' => 'Abaixo do Peso',
                'descricao' => 'Considere buscar orientação nutricional',
                'cor' => '#3498db',
                'icone' => '🔹'
            ];
        } elseif ($imc >= 18.5 && $imc < 24.9) {
            return [
                'classificacao' => 'Peso Normal',
                'descricao' => 'Parabéns! Mantenha hábitos saudáveis',
                'cor' => '#27ae60',
                'icone' => '✅'
            ];
        } elseif ($imc >= 25 && $imc < 29.9) {
            return [
                'classificacao' => 'Sobrepeso',
                'descricao' => 'Atenção: considere ajustar alimentação e exercícios',
                'cor' => '#f39c12',
                'icone' => '⚠️'
            ];
        } elseif ($imc >= 30 && $imc < 34.9) {
            return [
                'classificacao' => 'Obesidade Grau I',
                'descricao' => 'Recomenda-se acompanhamento médico e nutricional',
                'cor' => '#e67e22',
                'icone' => '🔶'
            ];
        } elseif ($imc >= 35 && $imc < 39.9) {
            return [
                'classificacao' => 'Obesidade Grau II',
                'descricao' => 'Procure orientação médica especializada',
                'cor' => '#c0392b',
                'icone' => '🔴'
            ];
        } else {
            return [
                'classificacao' => 'Obesidade Grau III',
                'descricao' => 'Busque acompanhamento médico urgente',
                'cor' => '#8e44ad',
                'icone' => '🚨'
            ];
        }
    }

    /**
     * Calcula o peso ideal baseado no IMC normal (18.5 a 24.9)
     */
    public function calcularPesoIdeal() {
        if ($this->altura <= 0) {
            return [0, 0];
        }
        $min = 18.5 * ($this->altura * $this->altura);
        $max = 24.9 * ($this->altura * $this->altura);
        return [$min, $max];
    }

    // Getters para acesso aos dados
    public function getNome() { return $this->nome; }
    public function getPeso() { return $this->peso; }
    public function getAltura() { return $this->altura; }
}
?>