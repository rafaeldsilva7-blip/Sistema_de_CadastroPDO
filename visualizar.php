<?php
require_once "ProdutoDAO.php";

$idInformado = $_GET['id'];

$produtoDAO = new ProdutoDAO();
$informacoes = $produtoDAO->buscarPorID($idInformado);

if (!$informacoes){
    exit('ID não encontrado!');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto <?=$informacoes['nome']?></title>
</head>
<body>
    <p><b>ID: <?=$informacoes['id']?></b></p>
    <p><b>Nome: <?=$informacoes['nome']?></b></p>
    <p><b>Preço: <?=$informacoes['preco']?></b></p>
    <p><b>Quantidade: <?=$informacoes['quantidade']?></b></p>

    <a href="index.php">Voltar para a listagem de produtos</a>
</body>
</html>