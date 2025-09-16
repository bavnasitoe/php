<?php

include '../conexao.php';

$id = $_GET['id'] ?? null;

if($id === null){
    echo "ID do estudante não fornecido!";
    exit;
}

$sql = "select * from Estudantes where id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id);
$stmt->execute();

$estudante = $stmt->fetch((PDO::FETCH_ASSOC));

if($estudante === false){
    echo "Estudante não encontrado!";
    exit;

    echo "<h1>Informações do Estudante</h1>";
    echo "<p><strong>ID:</strong> ". htmlspecialchars($estudante['id']) . "</p>"; 
    echo "<p><strong>Nome:</strong> ". htmlspecialchars($estudante['nome']) . "</p>"; 
    echo "<p><strong>Email:</strong> ". htmlspecialchars($estudante['email']) . "</p>"; 
    echo "<p><strong>Idade:</strong> ". htmlspecialchars($estudante['idade']) . "</p>";    
}