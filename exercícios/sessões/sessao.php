<?php

session_start();

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $_SESSION["nome"] = $_POST["nome"];
    echo "Nome salvo na sessão!<br>";
    echo "<a href='bem_vindo.php'>Ir para a próxima página</a>";
} else {
    echo "<form action='' method='POST'>
    <label for='nome'>Nome:</label><br>
    <input type='text' id='nome' name='nome' required><br><br>
    <button type= 'submit'>Salvar</button>
    </form>";
}

?>