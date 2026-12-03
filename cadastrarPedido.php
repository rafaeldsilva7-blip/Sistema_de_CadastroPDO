<?php
    require_once "ProdutoDAO.php";

    $ProdutoDao = new ProdutoDAO();
    $arrayProdutos = $ProdutoDao->listar();


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Pedido</title>
</head>
<body>
    <h1>Cadastrar Pedido</h1>

    <form action="salvarPedido.php" method="post">
        <Label>Selecione o Produto:</Label>
        <select name="produto_id">
            <option value="" selected disable>SELECIONAR...</option>

        <!-- Foreach PHP -->
        <?php
        foreach ($arrayProdutos as $arrayProduto){
        ?>
        <option value="<?=$arrayProduto['id'] ?>"><?=$arrayProduto['nome']?></option>
        <?php
        }
        ?>
        </select>

        <br><br>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade">

        <br>

        <button type="submit">Enviar</button>

        <br><br>
        <a href="index.php">Voltar para o início</a>
    </form>
</body>
</html>