<?php

$resultado      = null;
$error          = null;
$expresion      = '';
$paso           = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $num3 = $_POST['num3'];
    $tipo = $_POST['tipo'];

    /*  validación  */
    if (!is_numeric($num1) || !is_numeric($num2) || !is_numeric($num3)) {
        $error = "Ingresa tres números válidos.";
    } else {
        $num1 = (float)$num1;
        $num2 = (float)$num2;
        $num3 = (float)$num3;

        if ($tipo === 'sin') {
            /*  sin paréntesis  */
            $mult      = $num2 * $num3;
            $resultado = $num1 + $mult;
            $expresion = "\$resultado = $num1 + $num2 * $num3;";
            $paso      = "Primero se evalúa la multiplicación ($num2 * $num3 = $mult), luego se suma $num1 + $mult";

        } else {
            /* con paréntesis */
            $suma      = $num1 + $num2;
            $resultado = $suma * $num3;
            $expresion = "\$resultado = ($num1 + $num2) * $num3;";
            $paso      = "Primero se evalúa la suma ($num1 + $num2 = $suma), luego se multiplica $suma * $num3";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Precedencia</title>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0f0a; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .cy-wrap { background: #0a0f0a; border: 1px solid #00ff88; padding: 1.8rem; width: 400px; font-family: 'Share Tech Mono', monospace; }
        .cy-title { font-family: 'Orbitron', monospace; color: #00ff88; font-size: 0.8rem; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 1.4rem; border-bottom: 1px solid #00ff8844; padding-bottom: 0.6rem; }
        .cy-label { font-size: 0.7rem; color: #00ff8899; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 5px; margin-top: 1rem; display: block; }
        .cy-row { display: flex; gap: 10px; }
        .cy-row > div { flex: 1; }
        .cy-input { width: 100%; padding: 10px 12px; background: #0a0f0a; border: 1px solid #00ff8855; color: #ffe600; font-family: 'Share Tech Mono', monospace; font-size: 1rem; outline: none; }
        .cy-input:focus { border-color: #00ff88; }
        .cy-select { width: 100%; padding: 10px 12px; background: #0a0f0a; border: 1px solid #00ff8855; color: #00ff88; font-family: 'Share Tech Mono', monospace; font-size: 0.82rem; outline: none; }
        .cy-btn { width: 100%; margin-top: 1.4rem; padding: 12px; background: #00ff88; color: #0a0f0a; font-family: 'Orbitron', monospace; font-size: 0.75rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; cursor: pointer; }
        .cy-btn:hover { background: #00cc66; }
        .cy-btn:active { transform: scale(0.98); }
        .cy-result { margin-top: 1.4rem; border: 1px solid #00ff8833; background: #0f1a0f; padding: 1rem; }
        .cy-expr { font-size: 0.88rem; color: #ffe600; margin-bottom: 10px; }
        .cy-paso { font-size: 0.82rem; color: #00ff8899; line-height: 2; margin-bottom: 10px; }
        .cy-paso strong { color: #00ff88; }
        .cy-valor { font-family: 'Orbitron', monospace; font-size: 1.8rem; color: #ffe600; letter-spacing: 2px; }
        .cy-tag { font-size: 0.7rem; color: #00ff8866; margin-bottom: 4px; }
        .cy-error { margin-top: 1rem; color: #ff4444; border: 1px solid #ff444444; background: #1a0f0f; padding: 10px; font-size: 0.8rem; }
    </style>
</head>
<body>
<div class="cy-wrap">
    <div class="cy-title">// Orden_Precedencia.php</div>

    <!-- formulario -->
    <form method="POST">

        <div class="cy-row">
            <div>
                <span class="cy-label">$a</span>
                <input class="cy-input" type="number" name="num1" step="any" placeholder="2"
                    value="<?= htmlspecialchars($_POST['num1'] ?? '') ?>">
            </div>
            <div>
                <span class="cy-label">$b</span>
                <input class="cy-input" type="number" name="num2" step="any" placeholder="3"
                    value="<?= htmlspecialchars($_POST['num2'] ?? '') ?>">
            </div>
            <div>
                <span class="cy-label">$c</span>
                <input class="cy-input" type="number" name="num3" step="any" placeholder="4"
                    value="<?= htmlspecialchars($_POST['num3'] ?? '') ?>">
            </div>
        </div>

        <span class="cy-label">expresion</span>
        <!-- selector -->
        <select class="cy-select" name="tipo">
            <option value="sin" <?= (($_POST['tipo'] ?? '') === 'sin') ? 'selected' : '' ?>>sin parentesis: A + B * C</option>
            <option value="con" <?= (($_POST['tipo'] ?? '') === 'con') ? 'selected' : '' ?>>con parentesis: (A + B) * C</option>
        </select>

        <button class="cy-btn" type="submit">[ evaluar ]</button>
    </form>

    <?php if ($error): ?>
        <div class="cy-error">// ERROR: <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!--  muestra resultado con pasos si se calculó -->
    <?php if ($resultado !== null): ?>
        <div class="cy-result">
            <div class="cy-expr">$resultado = <?= htmlspecialchars($expresion) ?>;</div>
            <div class="cy-paso"><?= $paso ?></div>
            <div class="cy-tag">$resultado =</div>
            <div class="cy-valor"><?= round($resultado, 4) ?></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
