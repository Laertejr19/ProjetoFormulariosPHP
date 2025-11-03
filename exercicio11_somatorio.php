<?php
$n = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = trim($_POST['n'] ?? '');
    if (empty($n)) $erros[] = "Número obrigatório.";
    $n_val = filter_var($n, FILTER_VALIDATE_INT);
    if ($n_val === false || $n_val <= 0) $erros[] = "Número inteiro positivo.";
    if (empty($erros)) {
        $soma = 0;
        for($i=1;$i<=$n_val;$i++) $soma += $i;
        $resultado = "A soma de 1 a $n_val é $soma";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>11. Somatório</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Somatório de 1 a N</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>N:</label><input type="text" name="n" value="<?= htmlspecialchars($n) ?>"></div>
<div><input type="submit" value="Calcular"></div>
</form>
</body>
</html>