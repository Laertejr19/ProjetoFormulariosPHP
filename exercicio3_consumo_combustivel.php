<?php
$distancia = $combustivel = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $distancia = trim($_POST['distancia'] ?? '');
    $combustivel = trim($_POST['combustivel'] ?? '');
    if (empty($distancia)) $erros[] = "Distância obrigatória.";
    if (empty($combustivel)) $erros[] = "Combustível obrigatório.";
    $distancia = str_replace(',', '.', $distancia);
    $combustivel = str_replace(',', '.', $combustivel);
    $dist_val = filter_var($distancia, FILTER_VALIDATE_FLOAT);
    $comb_val = filter_var($combustivel, FILTER_VALIDATE_FLOAT);
    if ($dist_val === false || $dist_val <= 0) $erros[] = "Distância inválida.";
    if ($comb_val === false || $comb_val <= 0) $erros[] = "Combustível inválido.";
    if (empty($erros)) {
        $consumo = $dist_val / $comb_val;
        $resultado = "Consumo médio: " . number_format($consumo, 2, ',', '.') . " Km/L";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>3. Consumo de Combustível</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:140px;}
</style>
</head>
<body>
<h2>Consumo de Combustível</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Distância (Km):</label><input type="text" name="distancia" value="<?= htmlspecialchars($distancia) ?>" placeholder="Ex: 300,0"></div>
<div><label>Combustível (L):</label><input type="text" name="combustivel" value="<?= htmlspecialchars($combustivel) ?>" placeholder="Ex: 50,0"></div>
<div><input type="submit" value="Calcular"></div>
</form>
</body>
</html>