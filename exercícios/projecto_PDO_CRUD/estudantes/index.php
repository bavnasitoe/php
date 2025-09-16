<?php

include '../conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "select * from Estudantes where id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $estudante = $stmt->fetch((PDO::FETCH_ASSOC));

    if ($estudante) {

        echo "<h1>Informações do Estudante</h1>";
        echo "<p><strong>ID:</strong> " . htmlspecialchars($estudante['id']) . "</p>";
        echo "<p><strong>Nome:</strong> " . htmlspecialchars($estudante['nome']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($estudante['email']) . "</p>";
        echo "<p><strong>Idade:</strong> " . htmlspecialchars($estudante['idade']) . "</p>";
    } else {

        echo "Estudante não encontrado.";
    }
} else {
    echo "ID do estudante não fornecido!";
}
