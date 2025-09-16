<?php 

require_once'../conexao.php';

if(!isset($_GET['id'])){
    echo "ID não informado";
    exit;
}

$id = $_GET['id'];

$sql = "delete from Estudantes where id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":id", $id);

if($stmt->execute()){
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao excluir o estudante";
}

