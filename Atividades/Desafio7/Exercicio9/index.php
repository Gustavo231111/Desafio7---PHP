<?php
// Inclui a classe Pessoa
require_once 'Pessoa.php';

$resultado = null;
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $peso = $_POST['peso'] ?? '';
    $altura = $_POST['altura'] ?? '';

    // Validação
    if (empty($nome) || empty($peso) || empty($altura)) {
        $erro = "⚠️ Preencha todos os campos!";
    } elseif ($peso <= 0 || $altura <= 0 || $altura > 3) {
        $erro = "⚠️ Verifique os valores: Peso > 0 e Altura entre 0 e 3 metros!";
    } else {
        $pessoa = new Pessoa($nome, $peso, $altura);
        $classificacao = $pessoa->classificarIMC();
        $pesoIdeal = $pessoa->calcularPesoIdeal();
        
        $resultado = [
            'nome' => $pessoa->getNome(),
            'peso' => number_format($pessoa->getPeso(), 1, ',', '.'),
            'altura' => number_format($pessoa->getAltura(), 2, ',', '.'),
            'imc' => number_format($pessoa->calcularIMC(), 1, ',', '.'),
            'classificacao' => $classificacao['classificacao'],
            'descricao' => $classificacao['descricao'],
            'cor' => $classificacao['cor'],
            'icone' => $classificacao['icone'],
            'peso_ideal_min' => number_format($pesoIdeal[0], 1, ',', '.'),
            'peso_ideal_max' => number_format($pesoIdeal[1], 1, ',', '.')
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 9 - Calculadora de IMC</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 500px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); padding: 25px; text-align: center; }
        .header h1 { color: #2c3e50; font-size: 24px; margin: 0; }
        .header p { color: rgba(44, 62, 80, 0.8); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: #a8edea; outline: none; }
        button { width: 100%; padding: 15px; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #2c3e50; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(168, 237, 234, 0.4); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Card de Resultado IMC */
        .resultado-imc { background: #f8f9fa; border-radius: 15px; padding: 25px; margin-top: 25px; text-align: center; border: 3px solid; }
        .nome-usuario { font-size: 18px; color: #555; margin-bottom: 10px; }
        .valor-imc { font-size: 48px; font-weight: bold; margin: 10px 0; }
        .classificacao { font-size: 20px; font-weight: bold; margin: 10px 0; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .descricao { color: #7f8c8d; font-size: 14px; margin: 15px 0; padding: 10px; background: rgba(0,0,0,0.05); border-radius: 8px; }
        
        .dados-pessoais { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 20px 0; }
        .dado-item { background: white; padding: 12px; border-radius: 8px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .dado-item label { font-size: 11px; color: #7f8c8d; text-transform: uppercase; }
        .dado-item p { font-size: 16px; font-weight: bold; color: #2c3e50; margin-top: 5px; }
        
        .peso-ideal { background: #e8f8f5; padding: 15px; border-radius: 10px; margin-top: 15px; border-left: 4px solid #27ae60; }
        .peso-ideal p { margin: 5px 0; font-size: 14px; color: #2c3e50; }
        .peso-ideal strong { color: #27ae60; }
        
        .tabela-imc { margin-top: 25px; background: #f8f9fa; border-radius: 10px; padding: 15px; }
        .tabela-imc h4 { color: #555; font-size: 14px; margin-bottom: 10px; }
        .faixa-imc { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #ddd; font-size: 13px; }
        .faixa-imc:last-child { border-bottom: none; }
        .faixa-imc span { color: #7f8c8d; }
        .faixa-imc strong { color: #2c3e50; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>⚖️ Calculadora de IMC</h1>
        <p>Índice de Massa Corporal - Classificação OMS</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($resultado): ?>
            <div class="resultado-imc" style="border-color: <?php echo $resultado['cor']; ?>">
                <div class="nome-usuario">👤 <?php echo $resultado['nome']; ?></div>
                
                <div class="dados-pessoais">
                    <div class="dado-item">
                        <label>Peso</label>
                        <p><?php echo $resultado['peso']; ?> kg</p>
                    </div>
                    <div class="dado-item">
                        <label>Altura</label>
                        <p><?php echo $resultado['altura']; ?> m</p>
                    </div>
                    <div class="dado-item">
                        <label>IMC</label>
                        <p><?php echo $resultado['imc']; ?></p>
                    </div>
                </div>
                
                <div class="valor-imc" style="color: <?php echo $resultado['cor']; ?>">
                    <?php echo $resultado['imc']; ?>
                </div>
                
                <div class="classificacao" style="color: <?php echo $resultado['cor']; ?>">
                    <span><?php echo $resultado['icone']; ?></span>
                    <span><?php echo $resultado['classificacao']; ?></span>
                </div>
                
                <div class="descricao">
                    <?php echo $resultado['descricao']; ?>
                </div>
                
                <div class="peso-ideal">
                    <p><strong>🎯 Peso Ideal para sua altura:</strong></p>
                    <p>Entre <strong><?php echo $resultado['peso_ideal_min']; ?> kg</strong> e <strong><?php echo $resultado['peso_ideal_max']; ?> kg</strong></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>👤 Nome</label>
                <input type="text" name="nome" placeholder="Ex: Maria Silva" value="<?php echo $_POST['nome'] ?? ''; ?>" required>
            </div>

            <div class="row" style="gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>⚖️ Peso (kg)</label>
                    <input type="number" name="peso" step="0.1" min="0" placeholder="Ex: 70.5" value="<?php echo $_POST['peso'] ?? ''; ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>📏 Altura (m)</label>
                    <input type="number" name="altura" step="0.01" min="0" max="3" placeholder="Ex: 1.75" value="<?php echo $_POST['altura'] ?? ''; ?>" required>
                </div>
            </div>

            <button type="submit">🧮 Calcular IMC</button>
        </form>

        <!-- Tabela de Referência OMS -->
        <div class="tabela-imc">
            <h4>📊 Tabela de Classificação (OMS)</h4>
            <div class="faixa-imc"><span>IMC &lt; 18.5</span> <strong>Abaixo do Peso</strong></div>
            <div class="faixa-imc"><span>18.5 - 24.9</span> <strong style="color: #27ae60;">Peso Normal</strong></div>
            <div class="faixa-imc"><span>25.0 - 29.9</span> <strong style="color: #f39c12;">Sobrepeso</strong></div>
            <div class="faixa-imc"><span>30.0 - 34.9</span> <strong style="color: #e67e22;">Obesidade I</strong></div>
            <div class="faixa-imc"><span>35.0 - 39.9</span> <strong style="color: #c0392b;">Obesidade II</strong></div>
            <div class="faixa-imc"><span>IMC ≥ 40</span> <strong style="color: #8e44ad;">Obesidade III</strong></div>
        </div>
    </div>
</div>

</body>
</html>