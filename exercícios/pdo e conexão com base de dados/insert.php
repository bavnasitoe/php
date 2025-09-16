<?php

include'conexao.php';

$nome = 'Bávna';
$email = 'bavna@gmail.com';
$idade = 21;

try{
    $stmt = $pdo->prepare("insert into usuarios (nome, email, idade) values (?,?,?)");

    $stmt->execute([$nome, $email, $idade]);

    echo "Usuário adicionado com sucesso!";
} catch(PDOException $e){
    echo "Erro ao adicionar usuário: " . $e->getMessage();
}

?>
