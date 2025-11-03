<?php
$itens = [];
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['itens'])) {
    $itens = $_POST['itens'];
    if(empty($itens)) $resultado = "Nenhum item selecionado.";
    else {
        $lista = "<ul>";
        foreach($itens as $item) $lista .= "<li>$item</li>";
        $lista .= "</ul>";
        $resultado = "Itens selecionados:$lista";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>14. Lista de Compras</title>
<style>
body{font-family:Arial;margin:20px;}
.resultado{background:#f4f4f4;padding:15px;margin-top:20px;}
ul{list-style:none;padding-left:0;}
</style>
</head>
<body>
<h2>Lista de Compras</h2>
<form method="post">
<div><input type="checkbox" name="itens[]" value="Arroz" id="c1"><label for="c1">Arroz</label></div>
<div><input type="checkbox" name="itens[]" value="Feijão" id="c2"><label for="c2">Feijão</label></div>
<div><input type="checkbox" name="itens[]" value="Leite" id="c3"><label for="c3">Leite</label></div>
<div><input type="checkbox" name="itens[]" value="Ovos" id="c4"><label for="c4">Ovos</label></div>
<div><input type="submit" value="Enviar"></div>
</form>
<?php if ($resultado): ?>
<div class="resultado"><?= $resultado ?></div>
<?php endif; ?>
</body>
</html>