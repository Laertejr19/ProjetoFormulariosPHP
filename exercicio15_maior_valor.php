<?php
$numeros = [];
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['numeros'])) {
    $nums_post = $_POST['numeros'];
    $validos = 0;
    foreach($nums_post as $i => $v){
        $v = trim($v);
        if($v==='') $erros[] = "Número ".($i+1)." obrigatório.";
        $v = str_replace(',', '.', $v);
        $val = filter_var($v, FILTER_VALIDATE_FLOAT);
        if($val===false) $erros[] = "Número ".($i+1)." inválido.";
        else {$numeros[] = $val; $validos++;}
    }
    if($validos==5 && empty($erros)){
        $maior = $numeros[0];
        foreach($numeros as $n) if($n > $maior) $maior = $n;
        $resultado = "O maior número digitado foi: $maior";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>15. Maior Valor</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Encontrar o Maior</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<?php for($i=0;$i<5;$i++): ?>
<div><label>Número <?= $i+1 ?>:</label><input type="text" name="numeros[]" value="<?= htmlspecialchars($numeros[$i]??'') ?>"></div>
<?php endfor; ?>
<div><input type="submit" value="Verificar"></div>
</form>
</body>
</html>