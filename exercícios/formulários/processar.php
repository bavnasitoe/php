<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nome = $_POST["nome"];
    $idade = $_POST["idade"];
    $email = $_POST["email"];

    echo "Olá, $nome! Você tem $idade anos e seu e-mail é $email.";
} else{
    echo "Por favor, envie os dados pelo formulário.";
}




/* 
Para redirecionar e exibir os dados e a mensagem em outra página usamos o header:

header("Location: exibir.php?nome=$nome&idade=$idade&email=$email");

*/

?>

