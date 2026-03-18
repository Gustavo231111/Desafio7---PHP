<?php
/**
 * CLASSE RESERVA HOTEL
 * Responsável por cálculos de hospedagem e reservas
 */
class ReservaHotel {
    
    // Propriedades Privadas (Encapsulamento)
    private $nomeHospede;
    private $numeroNoites;
    private $tipoQuarto;
    
    // Tabela de preços dos quartos (constante de classe)
    private const PRECOS_QUARTOS = [
        'simples' => 120.00,
        'luxo'    => 200.00,
        'suite'   => 350.00
    ];
    
    // Configurações de desconto
    private const DIAS_PARA_DESCONTO = 5;
    private const PERCENTUAL_DESCONTO = 0.10; // 10%

    /**
     * Construtor da Classe
     */
    public function __construct($nomeHospede, $numeroNoites, $tipoQuarto) {
        $this->nomeHospede = ucwords(strtolower(trim($nomeHospede)));
        $this->numeroNoites = intval($numeroNoites);
        $this->tipoQuarto = strtolower(trim($tipoQuarto));
    }

    /**
     * Retorna o preço da diária baseado no tipo de quarto
     * Usa switch para seleção do preço
     */
    private function getPrecoDiaria() {
        switch ($this->tipoQuarto) {
            case 'simples':
                return self::PRECOS_QUARTOS['simples'];
            case 'luxo':
                return self::PRECOS_QUARTOS['luxo'];
            case 'suite':
                return self::PRECOS_QUARTOS['suite'];
            default:
                return self::PRECOS_QUARTOS['simples']; // Preço padrão
        }
    }

    /**
     * Calcula o valor bruto da hospedagem (sem descontos)
     */
    public function calcularValorBruto() {
        return $this->getPrecoDiaria() * $this->numeroNoites;
    }

    /**
     * Calcula o desconto aplicável (se houver)
     * Retorna o valor do desconto em R$
     */
    public function calcularDesconto() {
        if ($this->numeroNoites > self::DIAS_PARA_DESCONTO) {
            return $this->calcularValorBruto() * self::PERCENTUAL_DESCONTO;
        }
        return 0;
    }

    /**
     * Calcula o valor final da hospedagem
     */
    public function calcularValorFinal() {
        return $this->calcularValorBruto() - $this->calcularDesconto();
    }

    /**
     * Gera mensagem de boas-vindas personalizada
     * Método SEM retorno numérico, apenas string
     */
    public function gerarMensagemBoasVindas() {
        $mensagem = "🌟 Bem-vindo(a), {$this->nomeHospede}!";
        
        if ($this->calcularDesconto() > 0) {
            $mensagem .= "\n🎉 Parabéns! Você ganhou 10% de desconto por ficar mais de " . self::DIAS_PARA_DESCONTO . " noites!";
        }
        
        return $mensagem;
    }

    /**
     * Retorna informações formatadas para exibição
     */
    public function getResumoReserva() {
        $desconto = $this->calcularDesconto();
        
        return [
            'hospede' => $this->nomeHospede,
            'quarto' => ucfirst($this->tipoQuarto),
            'noites' => $this->numeroNoites,
            'valor_diaria' => number_format($this->getPrecoDiaria(), 2, ',', '.'),
            'valor_bruto' => number_format($this->calcularValorBruto(), 2, ',', '.'),
            'desconto' => $desconto > 0 ? number_format($desconto, 2, ',', '.') : '—',
            'valor_final' => number_format($this->calcularValorFinal(), 2, ',', '.'),
            'tem_desconto' => $desconto > 0
        ];
    }

    // Getters
    public function getNomeHospede() { return $this->nomeHospede; }
    public function getTipoQuarto() { return ucfirst($this->tipoQuarto); }
    public function getNumeroNoites() { return $this->numeroNoites; }
}
?>