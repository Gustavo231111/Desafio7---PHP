<?php
// Inclui a classe Produto
require_once 'Produto.php';

$mensagem = "";
$tipoMensagem = "";
$produto = null;

// Inicializa ou carrega o produto da sessão
session_start();

// Se veio do formulário de criação
if (isset($_POST['acao']) && $_POST['acao'] == 'criar') {
    $nome = trim($_POST['nome'] ?? '');
    $quantidade = $_POST['quantidade'] ?? '';
    $valor = $_POST['valor'] ?? '';

    if (empty($nome) || empty($quantidade) || empty($valor)) {
        $mensagem = "⚠️ Preencha todos os campos!";
        $tipoMensagem = "error";
    } elseif ($quantidade < 0 || $valor < 0) {
        $mensagem = "⚠️ Valores não podem ser negativos!";
        $tipoMensagem = "error";
    } else {
        $produto = new Produto($nome, $quantidade, $valor);
        $_SESSION['produto'] = serialize($produto);
    }
}

// Se já existe produto na sessão e veio movimentação
if (isset($_SESSION['produto']) && !isset($produto)) {
    $produto = unserialize($_SESSION['produto']);
}

// Processa movimentações de estoque
if ($produto && isset($_POST['acao']) && in_array($_POST['acao'], ['entrada', 'saida'])) {
    $quantidadeMov = intval($_POST['quantidade_mov'] ?? 0);
    
    if ($_POST['acao'] == 'entrada') {
        $resultado = $produto->entradaEstoque($quantidadeMov);
    } else {
        $resultado = $produto->saidaEstoque($quantidadeMov);
    }
    
    $mensagem = $resultado['mensagem'];
    $tipoMensagem = $resultado['sucesso'] ? "success" : "error";
    
    // Atualiza sessão
    $_SESSION['produto'] = serialize($produto);
}

// Resetar estoque
if (isset($_POST['acao']) && $_POST['acao'] == 'resetar') {
    session_destroy();
    $produto = null;
    $mensagem = "🔄 Estoque resetado!";
    $tipoMensagem = "info";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5 - Controle de Estoque</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 600px; overflow: hidden; }
        .header { background: #e84393; padding: 25px; text-align: center; }
        .header h1 { color: white; font-size: 24px; margin: 0; }
        .header p { color: rgba(255,255,255,0.8); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: #e84393; outline: none; }
        .row { display: flex; gap: 15px; }
        .row .form-group { flex: 1; }
        button { width: 100%; padding: 15px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-criar { background: #e84393; color: white; }
        .btn-criar:hover { background: #d6307b; }
        .btn-entrada { background: #00b894; color: white; }
        .btn-entrada:hover { background: #00a884; }
        .btn-saida { background: #d63031; color: white; }
        .btn-saida:hover { background: #c0292a; }
        .btn-reset { background: #636e72; color: white; }
        .btn-reset:hover { background: #555c60; }
        
        .mensagem { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .mensagem.error { background: #ffe6e6; color: #c0392b; border: 1px solid #fadbd8; }
        .mensagem.success { background: #d5f5e3; color: #27ae60; border: 1px solid #abebc6; }
        .mensagem.info { background: #d6eaf8; color: #2980b9; border: 1px solid #aed6f1; }
        
        /* Cards de Informação */
        .info-produto { background: #f8f9fa; border-radius: 10px; padding: 20px; margin-bottom: 20px; border-left: 5px solid #e84393; }
        .info-produto h3 { color: #e84393; margin-bottom: 15px; }
        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .info-item { background: white; padding: 15px; border-radius: 8px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .info-item label { font-size: 12px; color: #7f8c8d; text-transform: uppercase; }
        .info-item p { font-size: 18px; font-weight: bold; color: #2c3e50; margin-top: 5px; }
        .info-item.destaque { background: #e84393; color: white; }
        .info-item.destaque label { color: rgba(255,255,255,0.8); }
        .info-item.destaque p { color: white; }
        .alerta-estoque { background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin-top: 10px; text-align: center; border: 1px solid #ffc107; }
        
        /* Histórico */
        .historico { margin-top: 20px; background: #f8f9fa; border-radius: 10px; padding: 15px; }
        .historico h4 { color: #555; margin-bottom: 10px; font-size: 14px; }
        .historico-item { display: flex; justify-content: space-between; padding: 8px; border-bottom: 1px solid #e0e0e0; font-size: 13px; }
        .historico-item:last-child { border-bottom: none; }
        .historico-item.entrada { color: #00b894; }
        .historico-item.saida { color: #d63031; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>📦 Controle de Estoque</h1>
        <p>Gerencie entradas e saídas de produtos</p>
    </div>

    <div class="content">
        <?php if ($mensagem): ?>
            <div class="mensagem <?php echo $tipoMensagem; ?>"><?php echo $mensagem; ?></div>
        <?php endif; ?>

        <?php if (!$produto): ?>
            <!-- Formulário de Criação -->
            <form method="POST" action="">
                <input type="hidden" name="acao" value="criar">
                <div class="form-group">
                    <label>📦 Nome do Produto</label>
                    <input type="text" name="nome" placeholder="Ex: Smartphone Samsung" required>
                </div>
                <div class="row">
                    <div class="form-group">
                        <label>🔢 Quantidade Inicial</label>
                        <input type="number" name="quantidade" min="0" placeholder="0" required>
                    </div>
                    <div class="form-group">
                        <label>💰 Valor Unitário (R$)</label>
                        <input type="number" name="valor" step="0.01" min="0" placeholder="0.00" required>
                    </div>
                </div>
                <button type="submit" class="btn-criar">🚀 Criar Produto</button>
            </form>
        <?php else: ?>
            <!-- Painel de Controle -->
            <div class="info-produto">
                <h3>📋 <?php echo $produto->getNome(); ?></h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Quantidade</label>
                        <p><?php echo $produto->getQuantidade(); ?> un</p>
                    </div>
                    <div class="info-item">
                        <label>Valor Unitário</label>
                        <p>R$ <?php echo number_format($produto->getValorUnitario(), 2, ',', '.'); ?></p>
                    </div>
                    <div class="info-item destaque">
                        <label>Valor Total em Estoque</label>
                        <p>R$ <?php echo number_format($produto->getValorTotalEstoque(), 2, ',', '.'); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Status</label>
                        <p><?php echo $produto->isEstoqueBaixo() ? '⚠️ Baixo' : '✅ Normal'; ?></p>
                    </div>
                </div>
                <?php if ($produto->isEstoqueBaixo()): ?>
                    <div class="alerta-estoque">⚠️ Atenção: Estoque abaixo de 10 unidades!</div>
                <?php endif; ?>
            </div>

            <!-- Formulário de Movimentação -->
            <form method="POST" action="">
                <div class="row">
                    <div class="form-group">
                        <label>🔢 Quantidade</label>
                        <input type="number" name="quantidade_mov" min="1" placeholder="0" required>
                    </div>
                </div>
                <div class="row">
                    <button type="submit" name="acao" value="entrada" class="btn-entrada">📥 Entrada</button>
                    <button type="submit" name="acao" value="saida" class="btn-saida">📤 Saída</button>
                </div>
            </form>

            <form method="POST" action="" style="margin-top: 15px;">
                <button type="submit" name="acao" value="resetar" class="btn-reset">🔄 Resetar Estoque</button>
            </form>

            <!-- Histórico de Movimentações -->
            <div class="historico">
                <h4>📜 Histórico de Movimentações</h4>
                <?php foreach (array_reverse($produto->getHistorico()) as $mov): ?>
                    <div class="historico-item <?php echo strtolower($mov['tipo']); ?>">
                        <span><?php echo $mov['data']; ?> - <?php echo $mov['tipo']; ?></span>
                        <strong><?php echo $mov['quantidade']; ?> un</strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>