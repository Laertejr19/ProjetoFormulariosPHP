<?php
$dia = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dia = trim($_POST['dia'] ?? '');
    if (empty($dia)) $erros[] = "Dia obrigatório.";
    $dia_val = filter_var($dia, FILTER_VALIDATE_INT, ["options"=>["min_range"=>1,"max_range"=>7]]);
    if ($dia_val === false) $erros[] = "Dia inválido (1 a 7).";
    if (empty($erros)) {
        switch($dia_val){
            case 1: $nome="Domingo"; break;
            case 2: $nome="Segunda-feira"; break;
            case 3: $nome="Terça-feira"; break;
            case 4: $nome="Quarta-feira"; break;
            case 5: $nome="Quinta-feira"; break;
            case 6: $nome="Sexta-feira"; break;
            case 7: $nome="Sábado"; break;
            default: $nome="Inválido";
        }
        $resultado = "$dia_val - $nome";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>7. Dia da Semana</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Dia da Semana</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Número (1-7):</label><input type="text" name="dia" value="<?= htmlspecialchars($dia) ?>"></div>
<div><input type="submit" value="Verificar"></div>
</form>
</body>
</html>