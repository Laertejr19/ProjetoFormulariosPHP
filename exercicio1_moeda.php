<?php
$reais = $cotacao = '';
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reais = trim($_POST['reais'] ?? '');
    $cotacao = trim($_POST['cotacao'] ?? '');
    if (empty($reais)) $erros[] = "Valor em R$ obrigatório.";
    if (empty($cotacao)) $erros[] = "Cotação do dólar obrigatória.";
    $reais = str_replace(',', '.', $reais);
    $cotacao = str_replace(',', '.', $cotacao);
    $reais_val = filter_var($reais, FILTER_VALIDATE_FLOAT);
    $cotacao_val = filter_var($cotacao, FILTER_VALIDATE_FLOAT);
    if ($reais_val === false || $reais_val <= 0) $erros[] = "Valor em R$ inválido.";
    if ($cotacao_val === false || $cotacao_val <= 0) $erros[] = "Cotação inválida.";
    if (empty($erros)) {
        $dolar = $reais_val / $cotacao_val;
        $resultado = "R$ " . number_format($reais_val, 2, ',', '.') . " equivalem a US$ " . number_format($dolar, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>1. Conversor de Moedas</title>
<style>
body{font-family:Arial;margin:20px;}
.erro{color:red;background:#ffe8e8;padding:10px;margin-bottom:15px;}
.resultado{color:blue;background:#e8f0ff;padding:10px;margin-bottom:15px;}
div{margin-bottom:10px;}
label{display:inline-block;width:120px;}
</style>
</head>
<body>
<h2>Conversor de Moedas</h2>
<?php if ($erros): ?>
<div class="erro"><ul><?php foreach($erros as $e) echo "<li>$e</li>"; ?></ul></div>
<?php endif; ?>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
<form method="post">
<div><label>Valor (R$):</label><input type="text" name="reais" value="<?= htmlspecialchars($reais) ?>" placeholder="Ex: 100,00"></div>
<div><label>Cotação (USD):</label><input type="text" name="cotacao" value="<?= htmlspecialchars($cotacao) ?>" placeholder="Ex: 5,30"></div>
<div><input type="submit" value="Converter"></div>
</form>
</body>
</html>