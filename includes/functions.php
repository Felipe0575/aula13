<?php
// 1° 

// Exemplo de leitura de JSON
function lerDados($arquivo){
    $conteudo = file_get_contents($arquivo);
    return json_decode($conteudo, true);
}

// Exemplo de Escrrita em JSON
function salvarDados($arquivo, $dados) {
    $conteudo = json_encode($dados, JSON_PRETTY_PRINT);
    file_put_contents($arquivo, $conteudo);
}

// Exemplo de limpeza de dados
function limparDados($dados) {
    return trim(htmlspecialchars($dados));
}