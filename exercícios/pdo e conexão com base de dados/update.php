<?php

include'conexao.php';

$novoNome = "Bávna Sitoe";
$idUsuario = 1;

try{
    $stmt = $pdo->prepare("update usuarios set nome= ? where id = ?");

    $stmt->execute([$novoNome, $idUsuario]);

    echo "Usuário actualizado com sucesso!";
} catch(PDOException $e){
    echo "Erro ao actualizar usuário: " . $e->getMessage();
}

?>