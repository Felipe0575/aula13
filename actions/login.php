<?php
session_start();

require "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = limparDados($_POST['email']);
    $senha = limparDados($_POST['senha']);

    if (!isset($email) || !isset($senha) || empty($email) || empty ($senha)) {
        $_SESSION['erro_login'] = "Preencha os campos!";
        header('Location: ../public/formLogin.php');
        exit;
    }

    $nomeArquivo = "../dados/usuarios.json";
    $usuarios = lerDados($nomeArquivo);

foreach($usuarios as $u) {
    if($u['email'] === $email && password_verify($senha, $u["senha"])){
        $usuario_encontrado = true;
        $_SESSION['usuario'] = [
            "nome" => $u['nome'],
            "email" => $u['email']
        ];
        header('Location: ../index.php');
        exit;
    } 
    }
if (!$usuario_encontrado){
    header('Location: ../public/formLogin.php');
    exit;
}

} else{
    $_SESSION["erro_form"] = "Formulário inválido! Recarregue a página";
    header('Location: ../public/formLogin.php');
    exit;
}