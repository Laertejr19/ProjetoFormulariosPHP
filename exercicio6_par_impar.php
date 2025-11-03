<?php
$numero = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = trim($_POST['numero'] ?? '');
    if (empty($numero)) $erros[] = "Número obrigatório.";
    $num_val = filter_var($numero, FILTER_VALIDATE_INT);
    if ($num_val === false) $erros[] = "Número inteiro inválido.";
    if (empty($erros)) {
        $resultado = "O número $num_val é " . ($num_val % 2 == 0 ? "PAR" : "ÍMPAR");
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>6. Par ou Ímpar</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Par ou Ímpar</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Número:</label><input type="text" name="numero" value="<?= htmlspecialchars($numero) ?>"></div>
<div><input type="submit" value="Verificar"></div>
</form>
</body>
</html>