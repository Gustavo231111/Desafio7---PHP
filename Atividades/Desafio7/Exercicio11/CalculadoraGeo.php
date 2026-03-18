<?php
/**
 * CLASSE CALCULADORA GEOMÉTRICA
 * Responsável por cálculos de área de figuras geométricas
 */
class CalculadoraGeometrica {
    
    // Propriedades Privadas (Encapsulamento)
    private $figura;
    private $medidas;
    
    // Constante para valor de PI
    private const PI = M_PI;

    /**
     * Construtor da Classe
     */
    public function __construct($figura, $medidas) {
        $this->figura = strtolower(trim($figura));
        $this->medidas = array_map('floatval', $medidas);
    }

    /**
     * Calcula a área da figura selecionada
     * Usa switch para direcionar o cálculo correto
     */
    public function calcularArea() {
        switch ($this->figura) {
            case 'quadrado':
                return $this->calcularAreaQuadrado();
            case 'retangulo':
                return $this->calcularAreaRetangulo();
            case 'circulo':
                return $this->calcularAreaCirculo();
            default:
                return 0; // Figura não reconhecida
        }
    }

    /**
     * Método auxiliar: Área do Quadrado (lado²)
     */
    private function calcularAreaQuadrado() {
        $lado = $this->medidas['lado'] ?? 0;
        return $lado * $lado;
    }

    /**
     * Método auxiliar: Área do Retângulo (base × altura)
     */
    private function calcularAreaRetangulo() {
        $base = $this->medidas['base'] ?? 0;
        $altura = $this->medidas['altura'] ?? 0;
        return $base * $altura;
    }

    /**
     * Método auxiliar: Área do Círculo (π × raio²)
     */
    private function calcularAreaCirculo() {
        $raio = $this->medidas['raio'] ?? 0;
        return self::PI * ($raio * $raio);
    }

    /**
     * Retorna o nome formatado da figura
     */
    public function getNomeFigura() {
        switch ($this->figura) {
            case 'quadrado': return 'Quadrado';
            case 'retangulo': return 'Retângulo';
            case 'circulo': return 'Círculo';
            default: return 'Desconhecida';
        }
    }

    /**
     * Retorna a fórmula utilizada para o cálculo
     */
    public function getFormula() {
        switch ($this->figura) {
            case 'quadrado': return 'A = lado²';
            case 'retangulo': return 'A = base × altura';
            case 'circulo': return 'A = π × raio²';
            default: return '—';
        }
    }

    /**
     * Retorna o perímetro da figura (bônus educativo)
     */
    public function calcularPerimetro() {
        switch ($this->figura) {
            case 'quadrado':
                return ($this->medidas['lado'] ?? 0) * 4;
            case 'retangulo':
                $b = $this->medidas['base'] ?? 0;
                $h = $this->medidas['altura'] ?? 0;
                return 2 * ($b + $h);
            case 'circulo':
                $r = $this->medidas['raio'] ?? 0;
                return 2 * self::PI * $r;
            default:
                return 0;
        }
    }

    /**
     * Retorna resultado formatado para exibição
     */
    public function getResultadoFormatado() {
        $area = $this->calcularArea();
        
        return [
            'figura' => $this->getNomeFigura(),
            'formula' => $this->getFormula(),
            'area' => number_format($area, 2, ',', '.'),
            'perimetro' => number_format($this->calcularPerimetro(), 2, ',', '.'),
            'unidade' => $this->figura === 'circulo' ? 'π' : ''
        ];
    }

    // Getters
    public function getFigura() { return $this->figura; }
    public function getMedidas() { return $this->medidas; }
}
?>