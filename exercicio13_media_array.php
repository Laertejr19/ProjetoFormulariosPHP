<?php
$notas = [];
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['notas'])) {
    $notas_post = $_POST['notas'];
    $validas = 0;
    foreach($notas_post as $i => $v){
        $v = trim($v);
        if($v==='') $erros[] = "Nota ".($i+1)." obrigatória.";
        $v = str_replace(',', '.', $v);
        $val = filter_var($v, FILTER_VALIDATE_FLOAT, ["options"=>["min_range"=>0,"max_range"=>10]]);
        if($val===false) $erros[] = "Nota ".($i+1)." inválida (0-10).";
        else {$notas[] = $val; $validas++;}
    }
    if($validas==5 && empty($erros)){
        $media = array_sum($notas)/5;
        $resultado = "Média das 5 notas: " . number_format($media, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>13. Média de 5 Notas</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:60px;}
</style>
</head>
<body>
<h2>Média de 5 Notas</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<?php for($i=0;$i<5;$i++): ?>
<div><label>Nota <?= $i+1 ?>:</label><input type="text" name="notas[]" value="<?= htmlspecialchars($notas[$i]??'') ?>"></div>
<?php endfor; ?>
<div><input type="submit" value="Calcular"></div>
</form>
</body>
</html>