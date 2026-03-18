<?php
// Inclui a classe ConversorMoeda
require_once 'ConversorMoeda.php';

$resultado = null;
$erro = "";

// Processa o formulário quando enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valorReal = $_POST['valor_real'] ?? '';
    $moedaDestino = $_POST['moeda_destino'] ?? '';
    $cotacao = $_POST['cotacao'] ?? '';

    // Validação dos dados
    if (empty($valorReal) || empty($moedaDestino)) {
        $erro = "⚠️ Preencha o valor em Reais e escolha a moeda destino!";
    } elseif ($valorReal < 0) {
        $erro = "⚠️ O valor não pode ser negativo!";
    } else {
        // Cria o objeto ConversorMoeda
        $conversor = new ConversorMoeda($valorReal, $moedaDestino, $cotacao);
        
        $resultado = [
            'valor_original' => number_format($conversor->getValorReal(), 2, ',', '.'),
            'moeda' => $conversor->getNomeMoeda(),
            'simbolo' => $conversor->getSimboloMoeda(),
            'cotacao' => number_format($conversor->getCotacao(), 2, ',', '.'),
            'valor_convertido' => $conversor->getValorFormatado(),
            'codigo' => $conversor->getMoedaDestino()
        ];
    }
}

// Busca cotações de referência
$cotacoesRef = ConversorMoeda::getCotacoesMercado();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6 - Conversor de Moedas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 500px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; text-align: center; }
        .header h1 { color: white; font-size: 24px; margin: 0; }
        .header p { color: rgba(255,255,255,0.8); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus, .form-group select:focus { border-color: #667eea; outline: none; }
        .cotacao-sugestao { font-size: 12px; color: #7f8c8d; margin-top: 5px; font-style: italic; }
        button { width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Card de Resultado */
        .resultado { background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; padding: 25px; margin-top: 25px; text-align: center; border: 2px solid #667eea; }
        .resultado-titulo { font-size: 14px; color: #7f8c8d; text-transform: uppercase; margin-bottom: 10px; }
        .resultado-valor { font-size: 36px; font-weight: bold; color: #667eea; margin: 10px 0; }
        .resultado-moeda { font-size: 18px; color: #555; margin-bottom: 20px; }
        .detalhes { background: white; border-radius: 10px; padding: 15px; margin-top: 15px; }
        .detalhes-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #ddd; }
        .detalhes-row:last-child { border-bottom: none; }
        .detalhes-row span { color: #555; }
        .detalhes-row strong { color: #2c3e50; }
        
        /* Cotações de Referência */
        .cotacoes-ref { margin-top: 25px; background: #f8f9fa; border-radius: 10px; padding: 15px; }
        .cotacoes-ref h4 { color: #555; font-size: 14px; margin-bottom: 10px; }
        .cotacoes-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .cotacao-item { background: white; padding: 10px; border-radius: 8px; text-align: center; border: 1px solid #e0e0e0; }
        .cotacao-item strong { display: block; color: #667eea; font-size: 16px; }
        .cotacao-item span { font-size: 12px; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>💱 Conversor de Moedas</h1>
        <p>Real (BRL) para Dólar (USD) ou Euro (EUR)</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($resultado): ?>
            <div class="resultado">
                <div class="resultado-titulo">Valor Convertido</div>
                <div class="resultado-valor">
                    <?php echo $resultado['simbolo']; ?> <?php echo $resultado['valor_convertido']; ?>
                </div>
                <div class="resultado-moeda"><?php echo $resultado['moeda']; ?></div>
                
                <div class="detalhes">
                    <div class="detalhes-row">
                        <span>Valor Original (BRL):</span>
                        <strong>R$ <?php echo $resultado['valor_original']; ?></strong>
                    </div>
                    <div class="detalhes-row">
                        <span>Cotação Usada:</span>
                        <strong>R$ <?php echo $resultado['cotacao']; ?></strong>
                    </div>
                    <div class="detalhes-row">
                        <span>Moeda Destino:</span>
                        <strong><?php echo $resultado['codigo']; ?></strong>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>💵 Valor em Reais (R$)</label>
                <input type="number" name="valor_real" step="0.01" min="0" placeholder="Ex: 1000.00" value="<?php echo $_POST['valor_real'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label>🌍 Moeda Destino</label>
                <select name="moeda_destino" id="moeda_destino" required onchange="atualizarCotacao()">
                    <option value="">Selecione...</option>
                    <option value="USD" <?php echo (($_POST['moeda_destino'] ?? '') == 'USD') ? 'selected' : ''; ?>>🇺🇸 Dólar Americano (USD)</option>
                    <option value="EUR" <?php echo (($_POST['moeda_destino'] ?? '') == 'EUR') ? 'selected' : ''; ?>>🇪🇺 Euro (EUR)</option>
                </select>
                <div class="cotacao-sugestao">
                    Cotação de referência: <span id="cotacao_referencia">-</span>
                </div>
            </div>

            <div class="form-group">
                <label>📊 Cotação Atual (R$ por 1 unidade)</label>
                <input type="number" name="cotacao" step="0.0001" min="0.01" placeholder="Ex: 5.00" value="<?php echo $_POST['cotacao'] ?? ''; ?>" id="input_cotacao">
                <div class="cotacao-sugestao">Deixe em branco para usar cotação padrão</div>
            </div>

            <button type="submit">🔄 Converter Agora</button>
        </form>

        <!-- Cotações de Referência -->
        <div class="cotacoes-ref">
            <h4>📈 Cotações de Referência (Mercado)</h4>
            <div class="cotacoes-grid">
                <div class="cotacao-item">
                    <strong>USD</strong>
                    <span>R$ <?php echo number_format($cotacoesRef['USD'], 2, ',', '.'); ?></span>
                </div>
                <div class="cotacao-item">
                    <strong>EUR</strong>
                    <span>R$ <?php echo number_format($cotacoesRef['EUR'], 2, ',', '.'); ?></span>
                </div>
                <div class="cotacao-item">
                    <strong>GBP</strong>
                    <span>R$ <?php echo number_format($cotacoesRef['GBP'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script para atualizar cotação sugerida automaticamente
    function atualizarCotacao() {
        const moeda = document.getElementById('moeda_destino').value;
        const referencia = document.getElementById('cotacao_referencia');
        const inputCotacao = document.getElementById('input_cotacao');
        
        const cotacoes = {
            'USD': '5.00',
            'EUR': '5.50'
        };
        
        if (cotacoes[moeda]) {
            referencia.textContent = 'R$ ' + cotacoes[moeda];
            // Preenche automaticamente se estiver vazio
            if (!inputCotacao.value) {
                inputCotacao.value = cotacoes[moeda];
            }
        } else {
            referencia.textContent = '-';
        }
    }
</script>

</body>
</html>