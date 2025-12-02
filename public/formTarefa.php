<?php
session_start();

if (!isset($_SESSION['usuario'])){
    header('Location: formLogin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Tarefas</title>
</head>
<body>
    <h2>Cadastrar nova tarefa</h2>
    
    <a href="painel.php">Listar Tarefas</a><br><br>
    <a href="../index.php">Início</a><br><br>

    <form action="../action/cadastroTarefas.php" method="post">
        <input type="text" name="titulo" placeholder="Título da tarefa"><br><br>
        <textarea name="descricao"></textarea><br><br>
        <input type="submit" value="Cadastrar Tarefa">
    </form>
    
</body>
</html>