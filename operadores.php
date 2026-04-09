<?php

$resultado = null;
$error     = null;
$expresion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $op   = $_POST['operacion'];

    /*  validación  */
    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Ingresa números válidos.";
    } else {
        $num1 = (float)$num1;
        $num2 = (float)$num2;

        if ($op === 'suma') {
            $resultado = $num1 + $num2;
            $expresion = "$num1 + $num2";

        } elseif ($op === 'resta') {
            $resultado = $num1 - $num2;
            $expresion = "$num1 - $num2";

        } elseif ($op === 'multiplicacion') {
            $resultado = $num1 * $num2;
            $expresion = "$num1 * $num2";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Operadores Aritméticos</title>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0f; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .cy-wrap { background: #0a0a0f; border: 1px solid #ff00ff; padding: 1.8rem; width: 380px; font-family: 'Share Tech Mono', monospace; }
        .cy-title { font-family: 'Orbitron', monospace; color: #ff00ff; font-size: 0.8rem; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 1.4rem; border-bottom: 1px solid #ff00ff44; padding-bottom: 0.6rem; }
        .cy-label { font-size: 0.7rem; color: #ff00ff99; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 5px; margin-top: 1rem; display: block; }
        .cy-input { width: 100%; padding: 10px 12px; background: #0f0f1a; border: 1px solid #ff00ff66; color: #00ffff; font-family: 'Share Tech Mono', monospace; font-size: 1rem; outline: none; }
        .cy-input:focus { border-color: #ff00ff; }
        .cy-select { width: 100%; padding: 10px 12px; background: #0f0f1a; border: 1px solid #ff00ff66; color: #ff00ff; font-family: 'Share Tech Mono', monospace; font-size: 0.9rem; outline: none; }
        .cy-btn { width: 100%; margin-top: 1.4rem; padding: 12px; background: #ff00ff; color: #0a0a0f; font-family: 'Orbitron', monospace; font-size: 0.75rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; cursor: pointer; }
        .cy-btn:hover { background: #cc00cc; }
        .cy-btn:active { transform: scale(0.98); }
        .cy-result { margin-top: 1.4rem; border: 1px solid #00ffff44; background: #0f0f1a; padding: 1rem; }
        .cy-expr { font-size: 0.82rem; color: #ff00ff99; margin-bottom: 8px; }
        .cy-expr span { color: #00ffff; }
        .cy-valor { font-family: 'Orbitron', monospace; font-size: 2rem; color: #00ffff; letter-spacing: 2px; }
        .cy-error { margin-top: 1rem; color: #ff4444; border: 1px solid #ff444444; background: #1a0f0f; padding: 10px; font-size: 0.8rem; }
    </style>
</head>
<body>
<div class="cy-wrap">
    <div class="cy-title">// Operadores_Aritméticos.php</div>

    <!-- formulario -->
    <form method="POST">

        <span class="cy-label">$numero1</span>
        <input class="cy-input" type="number" name="num1" step="any" placeholder="0"
            value="<?= htmlspecialchars($_POST['num1'] ?? '') ?>">

        <span class="cy-label">operacion</span>
        <select class="cy-select" name="operacion">
            <option value="suma"           <?= (($_POST['operacion'] ?? '') === 'suma')           ? 'selected' : '' ?>>+ suma</option>
            <option value="resta"          <?= (($_POST['operacion'] ?? '') === 'resta')          ? 'selected' : '' ?>>- resta</option>
            <option value="multiplicacion" <?= (($_POST['operacion'] ?? '') === 'multiplicacion') ? 'selected' : '' ?>>* multiplicacion</option>
        </select>

        <span class="cy-label">$numero2</span>
        <input class="cy-input" type="number" name="num2" step="any" placeholder="0"
            value="<?= htmlspecialchars($_POST['num2'] ?? '') ?>">

        <button class="cy-btn" type="submit">[ ejecutar ]</button>
    </form>

    <?php if ($error): ?>
        <div class="cy-error">// ERROR: <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!--  muestra resultado si se calculó -->
    <?php if ($resultado !== null): ?>
        <div class="cy-result">
            <div class="cy-expr">$resultado = <span><?= htmlspecialchars($expresion) ?>;</span></div>
            <div class="cy-valor"><?= round($resultado, 4) ?></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>