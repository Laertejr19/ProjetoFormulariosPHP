<?php
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mes = trim($_POST['mes'] ?? '');
    if (empty($mes)) $erros[] = "Mês obrigatório.";
    $mes_val = filter_var($mes, FILTER_VALIDATE_INT, ["options"=>["min_range"=>1,"max_range"=>12]]);
    if ($mes_val === false) $erros[] = "Mês inválido (1 a 12).";
    if (empty($erros)) {
        switch($mes_val){
            case 1: $nome="Janeiro"; break;
            case 2: $nome="Fevereiro"; break;
            case  3: $nome="Março"; break;
            case  4: $nome="Abril"; break;
            case  5: $nome="Maio"; break;
            case  6: $nome="Junho"; break;
            case  7: $nome="Julho"; break;
            case  8: $nome="Agosto"; break;
            case  9: $nome="Setembro"; break;
            case 10: $nome="Outubro"; break;
            case 11: $nome="Novembro"; break;
            case 12: $nome="Dezembro"; break;
        }
        $resultado = "$mes_val - $nome";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>9. Mês por Extenso</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:80px;}
</style>
</head>
<body>
<h2>Mês por Extenso</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Mês (1-12):</label><input type="text" name="mes" value="<?= htmlspecialchars($mes) ?>"></div>
<div><input type="submit" value="Verificar"></div>
</form>
</body>
</html>