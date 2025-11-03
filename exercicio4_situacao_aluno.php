<?php
$n1 = $n2 = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = trim($_POST['n1'] ?? '');
    $n2 = trim($_POST['n2'] ?? '');
    if (empty($n1)) $erros[] = "Nota 1 obrigatória.";
    if (empty($n2)) $erros[] = "Nota 2 obrigatória.";
    $n1 = str_replace(',', '.', $n1);
    $n2 = str_replace(',', '.', $n2);
    $n1_val = filter_var($n1, FILTER_VALIDATE_FLOAT, ["options"=>["min_range"=>0,"max_range"=>10]]);
    $n2_val = filter_var($n2, FILTER_VALIDATE_FLOAT, ["options"=>["min_range"=>0,"max_range"=>10]]);
    if ($n1_val === false) $erros[] = "Nota 1 inválida (0 a 10).";
    if ($n2_val === false) $erros[] = "Nota 2 inválida (0 a 10).";
    if (empty($erros)) {
        $media = ($n1_val + $n2_val) / 2;
        $situacao = $media >= 7 ? "Aprovado" : ($media >= 4 ? "Em Recuperação" : "Reprovado");
        $resultado = "Média: " . number_format($media, 2, ',', '.') . " - Situação: $situacao";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>4. Situação do Aluno</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Situação do Aluno</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Nota 1:</label><input type="text" name="n1" value="<?= htmlspecialchars($n1) ?>" placeholder="0 a 10"></div>
<div><label>Nota 2:</label><input type="text" name="n2" value="<?= htmlspecialchars($n2) ?>" placeholder="0 a 10"></div>
<div><input type="submit" value="Verificar"></div>
</form>
</body>
</html>