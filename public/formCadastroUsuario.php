<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário </title>
</head>
<body>
    <h2>Cadastrar Usuário</h2>

    <form action="../actions/cadastroUsuarios.php" method="post">
        <input type="text" name="nome" placeholder="Nome"><br><br>
        <input type="email" name="email" placeholder="E-mail"><br><Br></Br>
        <input type="password" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>

    <a href="formLogin.php"> Já tem uma conta? Faça o login</a>
    
</body>
</html>