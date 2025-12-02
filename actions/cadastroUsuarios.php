<?php
session_start();

require "../includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] === "POST"){

    // Pegar os dados do formulário
    $nome = limparDados($_POST['nome']);
    $email = limparDados($_POST["email"]);
    $senha = limparDados($_POST["senha"]);

    if (!isset($nome) || !isset($email) || !isset($senha) || empty($nome) || empty($email) || empty($senha)){
        $_SESSION["erro_form"] = "Preencha todos os campos.";
        header("Location: ../public/formCadastroUsuario.php");
        exit;
    }

    $nomeArquivo = "../dados/usuarios.json";
    $usuarios = lerDados($nomeArquivo);
    $novoUsuario = [
        "nome" => $nome,
        'email' => $email,
        'senha' => password_hash($senha, PASSWORD_DEFAULT)
    ];

    $usuarios[] = $novoUsuario;
    salvarDados($nomeArquivo,$usuarios);
    $_SESSION['usuario_cadastrado'] = "Usuário cadastrado com sucesso!";
    header('Location: ../public/formLogin.php');
    exit;


} else {
    $_SESSION["form_invalido"] = "Formulário inválido, recarregue a página.";
    header("Location: ../public/formCadastroUsuario.php");
    exit;
}