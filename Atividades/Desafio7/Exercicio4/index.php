<?php
// Inclui a classe Carro
require_once 'Carro.php';

$erro = "";
$carro = null;
$revisao = null;

// Processa o formulário quando enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $modelo = trim($_POST['modelo'] ?? '');
    $combustivel = $_POST['combustivel'] ?? '';
    $tanque = $_POST['tanque'] ?? '';
    $consumo = $_POST['consumo'] ?? '';
    $preco = $_POST['preco'] ?? '';
    $km = $_POST['km'] ?? '';

    // Validação dos dados
    if (empty($modelo) || empty($tanque) || empty($consumo) || empty($preco) || empty($km)) {
        $erro = "⚠️ Preencha todos os dados do veículo!";
    } elseif ($consumo <= 0 || $tanque <= 0) {
        $erro = "⚠️ Consumo e Tanque devem ser maiores que 0!";
    } else {
        // Cria o objeto Carro
        $carro = new Carro($modelo, $combustivel, $tanque, $consumo, $preco, $km);
        $revisao = $carro->verificarRevisao();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4 - Gestão de Veículo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 550px; overflow: hidden; }
        .header { background: #2c3e50; padding: 25px; text-align: center; }
        .header h1 { color: white; font-size: 24px; margin: 0; }
        .header p { color: rgba(255,255,255,0.7); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus, .form-group select:focus { border-color: #2c3e50; outline: none; }
        .row { display: flex; gap: 15px; }
        .row .form-group { flex: 1; }
        button { width: 100%; padding: 15px; background: #2c3e50; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { background: #34495e; transform: translateY(-2px); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Grid de Resultados */
        .resultado-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px; }
        .card { background: #f8f9fa; border-radius: 10px; padding: 20px; text-align: center; border: 2px solid #e0e0e0; }
        .card h4 { color: #7f8c8d; font-size: 13px; margin-bottom: 10px; text-transform: uppercase; }
        .card p { color: #2c3e50; font-size: 20px; font-weight: bold; margin: 0; }
        .card.destaque { grid-column: span 2; border-color: #2c3e50; background: #2c3e50; }
        .card.destaque h4 { color: rgba(255,255,255,0.7); }
        .card.destaque p { color: white; }
        .card.revisao-ok { border-color: #27ae60; background: #d5f5e3; }
        .card.revisao-vencida { border-color: #e74c3c; background: #fadbd8; }
        .card.revisao-ok p, .card.revisao-vencida p { font-size: 16px; }
        .info-veiculo { background: #ecf0f1; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .info-veiculo strong { color: #2c3e50; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🚗 Gestão de Veículo</h1>
        <p>Autonomia, custos e manutenção</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($carro && $revisao): ?>
            <div class="info-veiculo">
                <span>🚙 <strong><?php echo $carro->getModelo(); ?></strong></span>
                <span>⛽ <strong><?php echo $carro->getCombustivel(); ?></strong></span>
            </div>

            <div class="resultado-grid">
                <div class="card">
                    <h4>📍 Autonomia Máxima</h4>
                    <p><?php echo number_format($carro->calcularAutonomia(), 2, ',', '.'); ?> km</p>
                </div>
                <div class="card">
                    <h4>💵 Custo por KM</h4>
                    <p>R$ <?php echo number_format($carro->calcularCustoPorKm(), 2, ',', '.'); ?></p>
                </div>
                <div class="card revisao-<?php echo $revisao['status']; ?>">
                    <h4>🔧 Status da Revisão</h4>
                    <p><?php echo $revisao['mensagem']; ?></p>
                    <?php if ($revisao['kmFaltante'] > 0): ?>
                        <p style="font-size: 12px; margin-top: 5px; opacity: 0.8;">Faltam <?php echo number_format($revisao['kmFaltante'], 0, ',', '.'); ?> km</p>
                    <?php endif; ?>
                </div>
                <div class="card destaque">
                    <h4>📊 Resumo Técnico</h4>
                    <p style="font-size: 14px;">
                        Tanque: <?php echo $carro->getCapacidadeTanque(); ?>L | 
                        Consumo: <?php echo $carro->getConsumoMedio(); ?> km/L | 
                        KM Atual: <?php echo number_format($carro->getKmRodados(), 0, ',', '.'); ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>🚙 Modelo do Veículo</label>
                <input type="text" name="modelo" placeholder="Ex: Honda Civic 2024" value="<?php echo $_POST['modelo'] ?? ''; ?>" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>⛽ Combustível</label>
                    <select name="combustivel" required>
                        <option value="">Selecione...</option>
                        <option value="gasolina" <?php echo (($_POST['combustivel'] ?? '') == 'gasolina') ? 'selected' : ''; ?>>Gasolina</option>
                        <option value="etanol" <?php echo (($_POST['combustivel'] ?? '') == 'etanol') ? 'selected' : ''; ?>>Etanol</option>
                        <option value="flex" <?php echo (($_POST['combustivel'] ?? '') == 'flex') ? 'selected' : ''; ?>>Flex</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>💰 Preço Combustível (R$)</label>
                    <input type="number" name="preco" step="0.01" min="0" placeholder="5.50" value="<?php echo $_POST['preco'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>🛢️ Tanque Cheio (Litros)</label>
                    <input type="number" name="tanque" step="0.1" min="0" placeholder="50" value="<?php echo $_POST['tanque'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>📈 Consumo Médio (Km/L)</label>
                    <input type="number" name="consumo" step="0.1" min="0" placeholder="12.5" value="<?php echo $_POST['consumo'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>🔢 KM Rodados (Odômetro)</label>
                <input type="number" name="km" step="1" min="0" placeholder="Ex: 15000" value="<?php echo $_POST['km'] ?? ''; ?>" required>
            </div>

            <button type="submit">🔍 Analisar Veículo</button>
        </form>
    </div>
</div>

</body>
</html>