<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <form action="autenticacao.php" method="post">
        <!-- Campo email -->
        <label>E-mail</label>
        <br>
        <input type="text" name="email" id="email" placeholder="Digite aqui..." required>

        <br><br>

        <!-- Campo senha -->
        <label>Senha</label>
        <br>   
        <input type="password" name="senha" id="senha" placeholder="Digite aqui..." required>

        <br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>