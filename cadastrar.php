<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar novo produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>

    <form action="salvar.php" method="post">
        <label for="nome">Nome do Produto</label>
        <input type="text" id="nome" name="nome" placeholder="Insira aqui..." required>

        <br><br>

        <label for="preco">Preço do Produto</label>
        <input type="number" id="preco" name="preco" placeholder="Insira aqui..." required>

        <br><br>

        <label for="quantidade">Quantidade do Produto</label>
        <input type="number" id="quantidade" name="quantidade" placeholder="Insira aqui..." required>

        <br><br>

        <button type="submit">Enviar</button>

    </form>

    <a href="index.php">Página de Listagem</a>
</body>
</html>