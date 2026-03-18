<?php
// Inclui a classe Viagem
require_once 'Viagem.php';

$resultado = null;
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $origem = trim($_POST['origem'] ?? '');
    $destino = trim($_POST['destino'] ?? '');
    $distancia = $_POST['distancia'] ?? '';
    $tempo = $_POST['tempo'] ?? '';
    $consumo = $_POST['consumo'] ?? '';
    $preco = $_POST['preco'] ?? '';

    // Validação
    if (empty($origem) || empty($destino) || empty($distancia) || empty($tempo) || empty($consumo) || empty($preco)) {
        $erro = "⚠️ Preencha todos os campos da viagem!";
    } elseif ($distancia <= 0 || $tempo <= 0 || $consumo <= 0 || $preco < 0) {
        $erro = "⚠️ Valores devem ser maiores que zero (exceto preço que pode ser zero)!";
    } else {
        $viagem = new Viagem($origem, $destino, $distancia, $tempo, $consumo, $preco);
        
        $resultado = [
            'rota' => "{$viagem->getOrigem()} → {$viagem->getDestino()}",
            'distancia' => number_format($viagem->getDistanciaKm(), 1, ',', '.'),
            'tempo' => $viagem->getTempoFormatado(),
            'velocidade' => number_format($viagem->calcularVelocidadeMedia(), 1, ',', '.'),
            'consumo' => number_format($viagem->calcularConsumoEstimado(), 2, ',', '.'),
            'custo_total' => number_format($viagem->calcularCustoViagem(), 2, ',', '.'),
            'custo_km' => number_format($viagem->calcularCustoPorKm(), 2, ',', '.')
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7 - Planejador de Viagem</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 600px; overflow: hidden; }
        .header { background: #2c3e50; padding: 25px; text-align: center; }
        .header h1 { color: white; font-size: 24px; margin: 0; }
        .header p { color: rgba(255,255,255,0.8); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: #11998e; outline: none; }
        .row { display: flex; gap: 15px; }
        .row .form-group { flex: 1; }
        button { width: 100%; padding: 15px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Cards de Resultado */
        .resultado { background: #f8f9fa; border-radius: 12px; padding: 20px; margin-top: 25px; border: 2px solid #11998e; }
        .rota { text-align: center; font-size: 18px; font-weight: bold; color: #2c3e50; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px dashed #ddd; }
        .grid-resultados { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .card { background: white; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h4 { color: #7f8c8d; font-size: 12px; text-transform: uppercase; margin-bottom: 8px; }
        .card p { color: #2c3e50; font-size: 20px; font-weight: bold; margin: 0; }
        .card.destaque { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        .card.destaque h4 { color: rgba(255,255,255,0.9); }
        .card.destaque p { color: white; }
        .dica { background: #e8f8f5; padding: 12px; border-radius: 8px; margin-top: 15px; font-size: 13px; color: #16a085; border-left: 4px solid #11998e; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>✈️ Planejador de Viagem</h1>
        <p>Calcule custos, consumo e tempo de deslocamento</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($resultado): ?>
            <div class="resultado">
                <div class="rota">📍 <?php echo $resultado['rota']; ?></div>
                
                <div class="grid-resultados">
                    <div class="card">
                        <h4>📏 Distância</h4>
                        <p><?php echo $resultado['distancia']; ?> km</p>
                    </div>
                    <div class="card">
                        <h4>⏱️ Tempo Estimado</h4>
                        <p><?php echo $resultado['tempo']; ?></p>
                    </div>
                    <div class="card">
                        <h4>🚀 Velocidade Média</h4>
                        <p><?php echo $resultado['velocidade']; ?> km/h</p>
                    </div>
                    <div class="card">
                        <h4>⛽ Consumo Estimado</h4>
                        <p><?php echo $resultado['consumo']; ?> L</p>
                    </div>
                    <div class="card destaque">
                        <h4>💰 Custo Total</h4>
                        <p>R$ <?php echo $resultado['custo_total']; ?></p>
                    </div>
                    <div class="card">
                        <h4>📊 Custo por KM</h4>
                        <p>R$ <?php echo $resultado['custo_km']; ?></p>
                    </div>
                </div>
                
                <div class="dica">
                    💡 Dica: Para viagens longas, considere paradas para descanso a cada 2 horas de direção.
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="form-group">
                    <label>📍 Origem</label>
                    <input type="text" name="origem" placeholder="Ex: São Paulo" value="<?php echo $_POST['origem'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>🎯 Destino</label>
                    <input type="text" name="destino" placeholder="Ex: Rio de Janeiro" value="<?php echo $_POST['destino'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>📏 Distância (km)</label>
                    <input type="number" name="distancia" step="0.1" min="0" placeholder="Ex: 450" value="<?php echo $_POST['distancia'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>⏱️ Tempo Estimado (horas)</label>
                    <input type="number" name="tempo" step="0.1" min="0" placeholder="Ex: 5.5" value="<?php echo $_POST['tempo'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>🚗 Consumo do Veículo (km/L)</label>
                    <input type="number" name="consumo" step="0.1" min="0" placeholder="Ex: 12" value="<?php echo $_POST['consumo'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>💰 Preço Combustível (R$/L)</label>
                    <input type="number" name="preco" step="0.01" min="0" placeholder="Ex: 5.50" value="<?php echo $_POST['preco'] ?? ''; ?>" required>
                </div>
            </div>

            <button type="submit">🗺️ Calcular Viagem</button>
        </form>
    </div>
</div>

</body>
</html>