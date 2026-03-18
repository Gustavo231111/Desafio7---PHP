<?php
// Inclui a classe ReservaHotel
require_once 'ReservaHotel.php';

$reserva = null;
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $noites = $_POST['noites'] ?? '';
    $quarto = $_POST['quarto'] ?? '';

    // Validação
    if (empty($nome) || empty($noites) || empty($quarto)) {
        $erro = "⚠️ Preencha todos os campos da reserva!";
    } elseif ($noites <= 0) {
        $erro = "⚠️ O número de noites deve ser maior que zero!";
    } else {
        $reserva = new ReservaHotel($nome, $noites, $quarto);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10 - Reserva de Hotel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 550px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; text-align: center; color: white; }
        .header h1 { font-size: 24px; margin: 0; }
        .header p { opacity: 0.9; margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus, .form-group select:focus { border-color: #667eea; outline: none; }
        .precos-info { background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .precos-info strong { color: #667eea; }
        button { width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Card de Confirmação */
        .confirmacao { background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; padding: 25px; margin-top: 25px; border: 2px solid #667eea; }
        .boas-vindas { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        .boas-vindas p { margin: 5px 0; font-size: 15px; }
        .boas-vindas .destaque { font-size: 18px; font-weight: bold; margin-top: 10px; }
        
        .detalhes-reserva { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .detalhe-item { background: white; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .detalhe-item label { font-size: 12px; color: #7f8c8d; text-transform: uppercase; }
        .detalhe-item p { font-size: 18px; font-weight: bold; color: #2c3e50; margin-top: 5px; }
        .detalhe-item.destaque { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .detalhe-item.destaque label, .detalhe-item.destaque p { color: white; }
        .detalhe-item.desconto { background: #d5f5e3; border: 2px solid #27ae60; }
        .detalhe-item.desconto p { color: #27ae60; }
        
        .badge-desconto { display: inline-block; background: #27ae60; color: white; padding: 5px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; margin-top: 10px; }
        
        .observacoes { background: #e8f4fd; padding: 15px; border-radius: 10px; margin-top: 20px; font-size: 13px; color: #2c3e50; border-left: 4px solid #667eea; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🏨 Reserva de Hotel</h1>
        <p>Simule sua hospedagem com descontos especiais</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($reserva): 
            $resumo = $reserva->getResumoReserva();
        ?>
            <div class="confirmacao">
                <div class="boas-vindas">
                    <p>🌟 <?php echo $reserva->gerarMensagemBoasVindas(); ?></p>
                    <?php if ($resumo['tem_desconto']): ?>
                        <span class="badge-desconto">🎉 10% DE DESCONTO APLICADO!</span>
                    <?php endif; ?>
                </div>
                
                <div class="detalhes-reserva">
                    <div class="detalhe-item">
                        <label>👤 Hóspede</label>
                        <p><?php echo $resumo['hospede']; ?></p>
                    </div>
                    <div class="detalhe-item">
                        <label>🛏️ Tipo de Quarto</label>
                        <p><?php echo $resumo['quarto']; ?></p>
                    </div>
                    <div class="detalhe-item">
                        <label>📅 Noites</label>
                        <p><?php echo $resumo['noites']; ?></p>
                    </div>
                    <div class="detalhe-item">
                        <label>💵 Valor/Diária</label>
                        <p>R$ <?php echo $resumo['valor_diaria']; ?></p>
                    </div>
                    <div class="detalhe-item">
                        <label>📊 Valor Bruto</label>
                        <p>R$ <?php echo $resumo['valor_bruto']; ?></p>
                    </div>
                    <div class="detalhe-item <?php echo $resumo['tem_desconto'] ? 'desconto' : ''; ?>">
                        <label>🎁 Desconto</label>
                        <p><?php echo $resumo['desconto']; ?></p>
                    </div>
                    <div class="detalhe-item destaque" style="grid-column: span 2;">
                        <label>💰 TOTAL A PAGAR</label>
                        <p style="font-size: 24px;">R$ <?php echo $resumo['valor_final']; ?></p>
                    </div>
                </div>
                
                <div class="observacoes">
                    <strong>ℹ️ Observações:</strong><br>
                    • Check-in: 14h | Check-out: 12h<br>
                    • Café da manhã incluso em todos os quartos<br>
                    • Desconto de 10% para estadias acima de 5 noites
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>👤 Nome do Hóspede</label>
                <input type="text" name="nome" placeholder="Ex: João Silva" value="<?php echo $_POST['nome'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label>📅 Número de Noites</label>
                <input type="number" name="noites" min="1" placeholder="Ex: 3" value="<?php echo $_POST['noites'] ?? ''; ?>" required>
            </div>

            <div class="precos-info">
                <strong>🛏️ Escolha seu quarto:</strong><br>
                • Simples: R$ 120/noite<br>
                • Luxo: R$ 200/noite<br>
                • Suíte: R$ 350/noite<br>
                <em>✨ Fique mais de 5 noites e ganhe 10% de desconto!</em>
            </div>

            <div class="form-group">
                <label>Tipo de Quarto</label>
                <select name="quarto" required>
                    <option value="">Selecione...</option>
                    <option value="simples" <?php echo (($_POST['quarto'] ?? '') == 'simples') ? 'selected' : ''; ?>>🛏️ Quarto Simples (R$ 120/noite)</option>
                    <option value="luxo" <?php echo (($_POST['quarto'] ?? '') == 'luxo') ? 'selected' : ''; ?>>🌟 Quarto Luxo (R$ 200/noite)</option>
                    <option value="suite" <?php echo (($_POST['quarto'] ?? '') == 'suite') ? 'selected' : ''; ?>>👑 Suíte Presidencial (R$ 350/noite)</option>
                </select>
            </div>

            <button type="submit">🔐 Confirmar Reserva</button>
        </form>
    </div>
</div>

</body>
</html>