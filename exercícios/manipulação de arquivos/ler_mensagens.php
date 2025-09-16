<?php 

$arquivo = "mensagens.txt";

if(file_exists($arquivo)){
    $mensagens = file_get_contents($arquivo);
    echo nl2br($mensagens); //nl2br adiciona quebras de linha no texto
}else {
    echo "Nenhuma mensagem encontrada.";
}

?>