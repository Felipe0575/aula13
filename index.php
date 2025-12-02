<?php
session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
</head>
<body>
    <h1>Bem vindo, <? $_SESSION['usuario']['email'] ?></h1>
    <a href="public/formTarefa.php">Criar Tarefa</a><br><br>
    <a href="public/painel.php">Listar Tarefas</a><br><br>
    <a href="actions/logout.php">Desconectar</a>
</body>
</html>