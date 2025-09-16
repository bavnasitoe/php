<?php

session_start();

if(isset($_SESSION["nome"])){
    echo "Bem-vindo de volta, {$_SESSION["nome"]}";
} else {
    echo "Nenhum nome encontrado na sessão.";
}

?>