<?php
// Inclui a classe CalculadoraGeometrica
require_once 'CalculadoraGeometrica.php';

$resultado = null;
$erro = "";
$figuraSelecionada = $_POST['figura'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $figura = $_POST['figura'] ?? '';
    $medidas = [];

    // Coleta as medidas conforme a figura selecionada
    if ($figura === 'quadrado') {
        $medidas['lado'] = $_POST['lado'] ?? '';
    } elseif ($figura === 'retangulo') {
        $medidas['base'] = $_POST['base'] ?? '';
        $medidas['altura'] = $_POST['altura'] ?? '';
    } elseif ($figura === 'circulo') {
        $medidas['raio'] = $_POST['raio'] ?? '';
    }

    // Validação
    if (empty($figura)) {
        $erro = "⚠️ Selecione uma figura geométrica!";
    } elseif ($figura === 'quadrado' && ($medidas['lado'] === '' || $medidas['lado'] <= 0)) {
        $erro = "⚠️ Informe o lado do quadrado (valor > 0)!";
    } elseif ($figura === 'retangulo' && ($medidas['base'] === '' || $medidas['altura'] === '' || $medidas['base'] <= 0 || $medidas['altura'] <= 0)) {
        $erro = "⚠️ Informe base e altura do retângulo (valores > 0)!";
    } elseif ($figura === 'circulo' && ($medidas['raio'] === '' || $medidas['raio'] <= 0)) {
        $erro = "⚠️ Informe o raio do círculo (valor > 0)!";
    } else {
        $calc = new CalculadoraGeometrica($figura, $medidas);
        $resultado = $calc->getResultadoFormatado();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11 - Calculadora Geométrica</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 550px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); padding: 25px; text-align: center; }
        .header h1 { color: #2c3e50; font-size: 24px; margin: 0; }
        .header p { color: rgba(44, 62, 80, 0.8); margin-top: 5px; font-size: 14px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; color: #555; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus, .form-group select:focus { border-color: #a8edea; outline: none; }
        .row { display: flex; gap: 15px; }
        .row .form-group { flex: 1; }
        button { width: 100%; padding: 15px; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #2c3e50; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(168, 237, 234, 0.4); }
        .error { background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fadbd8; text-align: center; }
        
        /* Card de Resultado */
        .resultado { background: #f8f9fa; border-radius: 15px; padding: 25px; margin-top: 25px; border: 3px solid #a8edea; text-align: center; }
        .figura-icon { font-size: 48px; margin-bottom: 10px; }
        .figura-nome { font-size: 22px; font-weight: bold; color: #2c3e50; margin-bottom: 5px; }
        .formula { color: #7f8c8d; font-size: 14px; margin-bottom: 20px; font-style: italic; }
        .valor-area { font-size: 36px; font-weight: bold; color: #a8edea; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); margin: 10px 0; }
        .unidade { font-size: 16px; color: #7f8c8d; }
        
        .info-extra { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 20px; }
        .info-card { background: white; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .info-card label { font-size: 12px; color: #7f8c8d; text-transform: uppercase; }
        .info-card p { font-size: 18px; font-weight: bold; color: #2c3e50; margin-top: 5px; }
        
        /* Campos dinâmicos */
        .campos-dinamicos { background: #ecf0f1; padding: 20px; border-radius: 10px; margin: 15px 0; display: none; }
        .campos-dinamicos.ativo { display: block; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        
        .figura-selector { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
        .figura-option { background: white; border: 2px solid #e0e0e0; border-radius: 10px; padding: 15px; text-align: center; cursor: pointer; transition: 0.3s; }
        .figura-option:hover { border-color: #a8edea; transform: translateY(-2px); }
        .figura-option.selecionado { border-color: #a8edea; background: #e8f8f5; box-shadow: 0 5px 15px rgba(168, 237, 234, 0.3); }
        .figura-option .icon { font-size: 24px; margin-bottom: 8px; display: block; }
        .figura-option .nome { font-size: 13px; font-weight: 600; color: #2c3e50; }
        .figura-option input { display: none; }
        
        .dica { background: #e8f8f5; padding: 12px; border-radius: 8px; margin-top: 15px; font-size: 13px; color: #16a085; border-left: 4px solid #27ae60; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>📐 Calculadora Geométrica</h1>
        <p>Calcule áreas de figuras com facilidade</p>
    </div>

    <div class="content">
        <?php if ($erro): ?>
            <div class="error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($resultado): ?>
            <div class="resultado">
                <div class="figura-icon">
                    <?php 
                        echo $resultado['figura'] === 'Quadrado' ? '🔲' : 
                             ($resultado['figura'] === 'Retângulo' ? '▭' : '🔵'); 
                    ?>
                </div>
                <div class="figura-nome"><?php echo $resultado['figura']; ?></div>
                <div class="formula"><?php echo $resultado['formula']; ?></div>
                
                <div class="valor-area">
                    <?php echo $resultado['area']; ?>
                    <span class="unidade">u²</span>
                </div>
                
                <div class="info-extra">
                    <div class="info-card">
                        <label>📏 Perímetro</label>
                        <p><?php echo $resultado['perimetro']; ?> u</p>
                    </div>
                    <div class="info-card">
                        <label>🔢 Fórmula</label>
                        <p style="font-size: 14px;"><?php echo str_replace(['×', '²'], ['*', '^2'], $resultado['formula']); ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="formGeometria">
            <div class="form-group">
                <label>🔷 Selecione a Figura</label>
                <div class="figura-selector">
                    <label class="figura-option <?php echo $figuraSelecionada === 'quadrado' ? 'selecionado' : ''; ?>">
                        <input type="radio" name="figura" value="quadrado" <?php echo $figuraSelecionada === 'quadrado' ? 'checked' : ''; ?> onchange="mostrarCampos()">
                        <span class="icon">🔲</span>
                        <span class="nome">Quadrado</span>
                    </label>
                    <label class="figura-option <?php echo $figuraSelecionada === 'retangulo' ? 'selecionado' : ''; ?>">
                        <input type="radio" name="figura" value="retangulo" <?php echo $figuraSelecionada === 'retangulo' ? 'checked' : ''; ?> onchange="mostrarCampos()">
                        <span class="icon">▭</span>
                        <span class="nome">Retângulo</span>
                    </label>
                    <label class="figura-option <?php echo $figuraSelecionada === 'circulo' ? 'selecionado' : ''; ?>">
                        <input type="radio" name="figura" value="circulo" <?php echo $figuraSelecionada === 'circulo' ? 'checked' : ''; ?> onchange="mostrarCampos()">
                        <span class="icon">🔵</span>
                        <span class="nome">Círculo</span>
                    </label>
                </div>
            </div>

            <!-- Campos para Quadrado -->
            <div id="campos-quadrado" class="campos-dinamicos <?php echo $figuraSelecionada === 'quadrado' ? 'ativo' : ''; ?>">
                <div class="form-group">
                    <label>📏 Lado</label>
                    <input type="number" name="lado" step="0.01" min="0" placeholder="Ex: 5" value="<?php echo $_POST['lado'] ?? ''; ?>">
                </div>
            </div>

            <!-- Campos para Retângulo -->
            <div id="campos-retangulo" class="campos-dinamicos <?php echo $figuraSelecionada === 'retangulo' ? 'ativo' : ''; ?>">
                <div class="row">
                    <div class="form-group">
                        <label>↔️ Base</label>
                        <input type="number" name="base" step="0.01" min="0" placeholder="Ex: 8" value="<?php echo $_POST['base'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>↕️ Altura</label>
                        <input type="number" name="altura" step="0.01" min="0" placeholder="Ex: 4" value="<?php echo $_POST['altura'] ?? ''; ?>">
                    </div>
                </div>
            </div>

            <!-- Campos para Círculo -->
            <div id="campos-circulo" class="campos-dinamicos <?php echo $figuraSelecionada === 'circulo' ? 'ativo' : ''; ?>">
                <div class="form-group">
                    <label>🔘 Raio</label>
                    <input type="number" name="raio" step="0.01" min="0" placeholder="Ex: 3.5" value="<?php echo $_POST['raio'] ?? ''; ?>">
                </div>
            </div>

            <button type="submit">🧮 Calcular Área</button>
        </form>

        <div class="dica">
            💡 <strong>Dica:</strong> A área representa a superfície interna da figura. Use unidades consistentes (cm, m, etc.) para seus cálculos!
        </div>
    </div>
</div>

<script>
    // Função para mostrar/esconder campos dinamicamente
    function mostrarCampos() {
        // Esconde todos os campos primeiro
        document.querySelectorAll('.campos-dinamicos').forEach(el => {
            el.classList.remove('ativo');
        });
        
        // Remove seleção visual de todas as opções
        document.querySelectorAll('.figura-option').forEach(el => {
            el.classList.remove('selecionado');
        });
        
        // Mostra os campos da figura selecionada
        const figura = document.querySelector('input[name="figura"]:checked')?.value;
        if (figura) {
            document.getElementById('campos-' + figura)?.classList.add('ativo');
            // Adiciona seleção visual na opção escolhida
            event.target.closest('.figura-option')?.classList.add('selecionado');
        }
    }
    
    // Inicializa ao carregar a página
    document.addEventListener('DOMContentLoaded', mostrarCampos);
</script>

</body>
</html>