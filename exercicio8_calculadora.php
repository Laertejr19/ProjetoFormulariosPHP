<?php
$n1 = $n2 = $op = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = trim($_POST['n1'] ?? '');
    $n2 = trim($_POST['n2'] ?? '');
    $op = $_POST['op'] ?? '';
    if (empty($n1) || empty($n2) || empty($op)) $erros[] = "Todos os campos são obrigatórios.";
    $n1 = str_replace(',', '.', $n1);
    $n2 = str_replace(',', '.', $n2);
    $n1_val = filter_var($n1, FILTER_VALIDATE_FLOAT);
    $n2_val = filter_var($n2, FILTER_VALIDATE_FLOAT);
    if ($n1_val === false || $n2_val === false) $erros[] = "Números inválidos.";
    if ($op == 'dividir' && $n2_val == 0) $erros[] = "Divisão por zero.";
    if (empty($erros)) {
        switch($op){
            case 'somar': $res = $n1_val + $n2_val; $sinal = '+'; break;
            case 'subtrair': $res = $n1_val - $n2_val; $sinal = '-'; break;
            case 'multiplicar': $res = $n1_val * $n2_val; $sinal = 'x'; break;
            case 'dividir': $res = $n1_val / $n2_val; $sinal = '/'; break;
        }
        $resultado = "$n1_val $sinal $n2_val = " . number_format($res, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>8. Calculadora</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:60px;}
select{width:120px;}
</style>
</head>
<body>
<h2>Calculadora Simples</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>N1:</label><input type="text" name="n1" value="<?= htmlspecialchars($n1) ?>"></div>
<div><label>N2:</label><input type="text" name="n2" value="<?= htmlspecialchars($n2) ?>"></div>
<div><label>Operação:</label>
<select name="op">
<option value="somar" <?= $op=='somar'?'selected':'' ?>>Somar</option>
<option value="subtrair" <?= $op=='subtrair'?'selected':'' ?>>Subtrair</option>
<option value="multiplicar" <?= $op=='multiplicar'?'selected':'' ?>>Multiplicar</option>
<option value="dividir" <?= $op=='dividir'?'selected':'' ?>>Dividir</option>
</select></div>
<div><input type="submit" value="Calcular"></div>
</form>
</body>
</html>