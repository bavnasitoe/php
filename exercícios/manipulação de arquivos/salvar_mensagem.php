<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $mensagem = $_POST["mensagem"];
    $arquivo = "mensagens.txt";
    $conteudo = $mensagem . "\n";
    file_put_contents($arquivo, $conteudo, FILE_APPEND);
echo "Mensagem salva com sucesso!<br>";
echo "<a href='ler_mensagens.php'> Ver todas as mensagens<\a>";

}else {
    echo "Envie uma mensagem pelo formulário.";
}

?>