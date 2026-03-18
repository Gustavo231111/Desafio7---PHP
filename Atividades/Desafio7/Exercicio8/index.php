<?php
// Inclui a classe CalculadoraFinanceira
require_once 'CalculadoraFinanceira.php';

$resultado = null;
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = $_POST['valor'] ?? '';
    $parcelas = $_POST['parcelas'] ?? '';
    $juros = $_POST['juros'] ?? '';

    // Validação
    if (empty($valor) || empty($parcelas) || $juros === '') {
        $erro = "⚠️ Preencha todos os campos do financiamento!";
    } elseif ($valor <= 0 || $parcelas <= 0 || $juros < 0) {
        $erro = "⚠️ Valores devem ser maiores ou iguais a zero!";
    } else {
        $calc = new CalculadoraFinanceira($valor, $parcelas, $juros);
        
        $resultado = [
            'valor_original' => number_format($calc->getValorCompra(), 2, ',', '.'),
            'parcelas' => $calc->getNumeroParcelas(),
            'taxa_juros' => number_format($calc->getTaxaJurosMensal(), 2, ',', '.'),
            'total_pagar' => number_format($calc->calcularTotalAPagar(), 2, ',', '.'),
            'valor_parcela' => number_format($calc->calcularValorParcela(), 2, ',', '.'),
            'juros_pagos' => number_format($calc->calcularJurosPagos(), 2, ',', '.'),
            'porcentagem_juros' => number_format($calc->getPorcentagemJuros(), 1, ',', '.')
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8 - Calculadora Financeira</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 550px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; text-align: center; }
        .header h1 { color: white; font-size: 24px; margin: 0; }
        .header p { color: rgba(255,255,255,0.8); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: #667eea; outline: none; }
        .row { display: flex; gap: 15px; }
        .row .form-group { flex: 1; }
        button { width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Cards de Resultado */
        .resultado { background: #f8f9fa; border-radius: 12px; padding: 25px; margin-top: 25px; border: 2px solid #667eea; }
        .destaque-principal { text-align: center; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; color: white; margin-bottom: 20px; }
        .destaque-principal h3 { font-size: 14px; opacity: 0.9; margin-bottom: 10px; text-transform: uppercase; }
        .destaque-principal .valor { font-size: 32px; font-weight: bold; }
        .destaque-principal .sub { font-size: 14px; opacity: 0.8; margin-top: 5px; }
        
        .grid-info { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .info-card { background: white; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .info-card h4 { color: #7f8c8d; font-size: 12px; text-transform: uppercase; margin-bottom: 8px; }
        .info-card p { color: #2c3e50; font-size: 18px; font-weight: bold; margin: 0; }
        .info-card.juros { background: #fff3cd; border: 1px solid #ffc107; }
        .info-card.juros p { color: #856404; }
        
        .resumo-final { background: #e8f4fd; padding: 15px; border-radius: 10px; margin-top: 20px; border-left: 4px solid #667eea; }
        .resumo-final p { margin: 5px 0; font-size: 14px; color: #2c3e50; }
        .resumo-final strong { color: #667eea; }
        
        .alerta-juros { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-top: 15px; font-size: 13px; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>💰 Calculadora Financeira</h1>
        <p>Simule parcelamentos com juros compostos</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($resultado): ?>
            <div class="resultado">
                <div class="destaque-principal">
                    <h3>Valor de Cada Parcela</h3>
                    <div class="valor">R$ <?php echo $resultado['valor_parcela']; ?></div>
                    <div class="sub">em <?php echo $resultado['parcelas']; ?>x</div>
                </div>
                
                <div class="grid-info">
                    <div class="info-card">
                        <h4>💵 Valor Original</h4>
                        <p>R$ <?php echo $resultado['valor_original']; ?></p>
                    </div>
                    <div class="info-card">
                        <h4>📈 Total a Pagar</h4>
                        <p>R$ <?php echo $resultado['total_pagar']; ?></p>
                    </div>
                    <div class="info-card juros">
                        <h4>💸 Juros Pagos</h4>
                        <p>R$ <?php echo $resultado['juros_pagos']; ?></p>
                    </div>
                    <div class="info-card juros">
                        <h4>📊 % de Juros</h4>
                        <p><?php echo $resultado['porcentagem_juros']; ?>%</p>
                    </div>
                </div>
                
                <div class="resumo-final">
                    <p><strong>Taxa de Juros:</strong> <?php echo $resultado['taxa_juros']; ?>% ao mês</p>
                    <p><strong>Fórmula:</strong> Total = Valor × (1 + juro)<sup><?php echo $resultado['parcelas']; ?></sup></p>
                </div>
                
                <?php if ($resultado['porcentagem_juros'] > 50): ?>
                    <div class="alerta-juros">
                        ⚠️ Atenção: Juros acima de 50% indicam financiamento muito caro. Avalie outras opções!
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>💵 Valor da Compra (R$)</label>
                <input type="number" name="valor" step="0.01" min="0" placeholder="Ex: 1500.00" value="<?php echo $_POST['valor'] ?? ''; ?>" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>🔢 Número de Parcelas</label>
                    <input type="number" name="parcelas" min="1" max="60" placeholder="Ex: 12" value="<?php echo $_POST['parcelas'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>📈 Juros Mensal (%)</label>
                    <input type="number" name="juros" step="0.01" min="0" placeholder="Ex: 2.5" value="<?php echo $_POST['juros'] ?? ''; ?>" required>
                </div>
            </div>

            <button type="submit">🧮 Calcular Parcelas</button>
        </form>
    </div>
</div>

</body>
</html>