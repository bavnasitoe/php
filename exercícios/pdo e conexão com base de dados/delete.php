<?php

include'conexao.php';

$idUsuario = 1;

try{
    $stmt = $pdo->prepare("delete from usuarios where id=?");
    $stmt->execute([$idUsuario]);
    echo "Usuário deletado com sucesso!";
} catch(PDOException $e){
    echo "Erro ao deletar usuário: " . $e->getMessage();
}

?>