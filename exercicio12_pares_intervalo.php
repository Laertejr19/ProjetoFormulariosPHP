<?php
$inicio = $fim = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inicio = trim($_POST['inicio'] ?? '');
    $fim = trim($_POST['fim'] ?? '');
    if (empty($inicio) || empty($fim)) $erros[] = "Ambos os campos obrigatórios.";
    $ini_val = filter_var($inicio, FILTER_VALIDATE_INT);
    $fim_val = filter_var($fim, FILTER_VALIDATE_INT);
    if ($ini_val === false || $fim_val === false) $erros[] = "Números inteiros.";
    if (empty($erros)) {
        $pares = [];
        for($i=$ini_val;$i<=$fim_val;$i++) if($i%2==0) $pares[] = $i;
        $resultado = "Pares entre $ini_val e $fim_val: " . implode(', ', $pares);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>12. Pares no Intervalo</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Pares no Intervalo</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Início:</label><input type="text" name="inicio" value="<?= htmlspecialchars($inicio) ?>"></div>
<div><label>Fim:</label><input type="text" name="fim" value="<?= htmlspecialchars($fim) ?> debunk"></div>
<div><input type="submit" value="Listar"></div>
</form>
</body>
</html>