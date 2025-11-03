<?php
$n = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = trim($_POST['n'] ?? '');
    if (empty($n)) $erros[] = "Número obrigatório.";
    $n_val = filter_var($n, FILTER_VALIDATE_INT);
    if ($n_val === false || $n_val < 0) $erros[] = "Número inteiro não negativo.";
    if (empty($erros)) {
        $fat = 1;
        for($i=1;$i<=$n_val;$i++) $fat *= $i;
        $resultado = "O fatorial de $n_val é $fat";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>10. Fatorial</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Fatorial</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Número:</label><input type="text" name="n" value="<?= htmlspecialchars($n) ?>"></div>
<div><input type="submit" value="Calcular"></div>
</form>
</body>
</html>