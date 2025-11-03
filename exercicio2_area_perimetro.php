<?php
$base = $altura = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base = trim($_POST['base'] ?? '');
    $altura = trim($_POST['altura'] ?? '');
    if (empty($base)) $erros[] = "Base obrigatória.";
    if (empty($altura)) $erros[] = "Altura obrigatória.";
    $base = str_replace(',', '.', $base);
    $altura = str_replace(',', '.', $altura);
    $base_val = filter_var($base, FILTER_VALIDATE_FLOAT);
    $altura_val = filter_var($altura, FILTER_VALIDATE_FLOAT);
    if ($base_val === false || $base_val <= 0) $erros[] = "Base inválida.";
    if ($altura_val === false || $altura_val <= 0) $erros[] = "Altura inválida.";
    if (empty($erros)) {
        $area = $base_val * $altura_val;
        $perimetro = 2 * ($base_val + $altura_val);
        $resultado = "Área: " . number_format($area, 2, ',', '.') . " m²<br>Perímetro: " . number_format($perimetro, 2, ',', '.') . " m";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>2. Área e Perímetro</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Calculadora de Área e Perímetro</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Base (m):</label><input type="text" name="base" value="<?= htmlspecialchars($base) ?>" placeholder="Ex: 5,0"></div>
<div><label>Altura (m):</label><input type="text" name="altura" value="<?= htmlspecialchars($altura) ?>" placeholder="Ex: 3,0"></div>
<div><input type="submit" value="Calcular"></div>
</form>
</body>
</html>