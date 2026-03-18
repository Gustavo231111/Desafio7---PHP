<?php
class Aluno {
    private $nome;
    private $disciplina;
    private $nota1;
    private $nota2;
    private $nota3;

    // Construtor para inicializar os dados
    public function __construct($nome, $disciplina, $n1, $n2, $n3) {
        $this->nome = $nome;
        $this->disciplina = $disciplina;
        $this->nota1 = floatval($n1);
        $this->nota2 = floatval($n2);
        $this->nota3 = floatval($n3);
    }

    // Método para calcular a média
    public function calcularMedia() {
        return ($this->nota1 + $this->nota2 + $this->nota3) / 3;
    }

    // Método para verificar o status baseado na média
    public function verificarStatus() {
        $media = $this->calcularMedia();

        if ($media >= 7.0) {
            return "Aprovado";
        } elseif ($media >= 5.0 && $media < 7.0) {
            return "Recuperação";
        } else {
            return "Reprovado";
        }
    }

    // Getters para exibir os dados
    public function getNome() { return $this->nome; }
    public function getDisciplina() { return $this->disciplina; }
}

// --- 2. LÓGICA DE PROCESSAMENTO (PHP) ---
$resultado = null;
$erro = "";

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura e limpa os dados (Sanitização básica)
    $nome = trim($_POST['nome'] ?? '');
    $disciplina = trim($_POST['disciplina'] ?? '');
    $n1 = $_POST['nota1'] ?? '';
    $n2 = $_POST['nota2'] ?? '';
    $n3 = $_POST['nota3'] ?? '';

    // Validação de Dados
    if (empty($nome) || empty($disciplina) || empty($n1) || empty($n2) || empty($n3)) {
        $erro = "Por favor, preencha todos os campos.";
    } elseif (!is_numeric($n1) || !is_numeric($n2) || !is_numeric($n3)) {
        $erro = "As notas devem ser valores numéricos.";
    } else {
        // Instancia a classe e processa
        $aluno = new Aluno($nome, $disciplina, $n1, $n2, $n3);
        
        $resultado = [
            'nome' => $aluno->getNome(),
            'disciplina' => $aluno->getDisciplina(),
            'media' => number_format($aluno->calcularMedia(), 2, ',', '.'),
            'status' => $aluno->verificarStatus()
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Notas - Aluno</title>
    <style>
        /* CSS para deixar bonito */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #218838; }
        
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .result-card { background-color: #e9ecef; padding: 15px; border-radius: 5px; border-left: 5px solid #007bff; margin-top: 20px; }
        .result-item { display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        .status-badge { display: inline-block; padding: 5px 10px; border-radius: 20px; color: white; font-weight: bold; font-size: 14px; }
        .bg-aprovado { background-color: #28a745; }
        .bg-recuperacao { background-color: #ffc107; color: #333; }
        .bg-reprovado { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 Controle de Notas</h2>

    <!-- Exibe Mensagem de Erro se houver -->
    <?php if ($erro): ?>
        <div class="alert alert-error"><?php echo $erro; ?></div>
    <?php endif; ?>

    <!-- Exibe Resultado se o cálculo foi feito -->
    <?php if ($resultado): ?>
        <div class="result-card">
            <div class="result-item"><strong>Aluno:</strong> <span><?php echo $resultado['nome']; ?></span></div>
            <div class="result-item"><strong>Disciplina:</strong> <span><?php echo $resultado['disciplina']; ?></span></div>
            <div class="result-item"><strong>Média Final:</strong> <span><?php echo $resultado['media']; ?></span></div>
            
            <div style="text-align: center; margin-top: 15px;">
                <span class="status-badge 
                    <?php 
                        if($resultado['status'] == 'Aprovado') echo 'bg-aprovado';
                        elseif($resultado['status'] == 'Recuperação') echo 'bg-recuperacao';
                        else echo 'bg-reprovado';
                    ?>">
                    <?php echo $resultado['status']; ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Formulário HTML -->
    <form method="POST" action="">
        <div class="form-group">
            <label for="nome">Nome do Aluno:</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: João Silva" value="<?php echo $nome ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="disciplina">Disciplina:</label>
            <input type="text" id="disciplina" name="disciplina" placeholder="Ex: Matemática" value="<?php echo $disciplina ?? ''; ?>">
        </div>

        <div style="display: flex; gap: 10px;">
            <div class="form-group" style="flex: 1;">
                <label for="nota1">Nota 1:</label>
                <input type="number" step="0.1" min="0" max="10" id="nota1" name="nota1" value="<?php echo $n1 ?? ''; ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="nota2">Nota 2:</label>
                <input type="number" step="0.1" min="0" max="10" id="nota2" name="nota2" value="<?php echo $n2 ?? ''; ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="nota3">Nota 3:</label>
                <input type="number" step="0.1" min="0" max="10" id="nota3" name="nota3" value="<?php echo $n3 ?? ''; ?>">
            </div>
        </div>

        <button type="submit">Calcular Média</button>
    </form>
</div>

</body>
</html>













