<?php
$ano = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ano = trim($_POST['ano'] ?? '');
    if (empty($ano)) $erros[] = "Ano de nascimento obrigatório.";
    $ano_val = filter_var($ano, FILTER_VALIDATE_INT);
    if ($ano_val === false || $ano_val < 1900 || $ano_val > date('Y')) $erros[] = "Ano inválido.";
    if (empty($erros)) {
        $idade = date('Y') - $ano_val;
        $msg = $idade < 16 ? "Não pode votar" : ($idade < 18 || $idade >= 70 ? "Voto Facultativo" : "Voto Obrigatório");
        $resultado = "Idade: $idade anos - $msg";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>5. Votação</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:150px;}
</style>
</head>
<body>
<h2>Verificador de Idade</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Ano de Nascimento:</label><input type="text" name="ano" value="<?= htmlspecialchars($ano) ?>" placeholder="Ex: 1990"></div>
<div><input type="submit" value="Verificar"></div>
</form>
</body>
</html>