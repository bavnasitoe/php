<?php 

include'conexao.php';

try{
    $stmt = $pdo->query("select * from usuarios");
    
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($usuarios as $usuario){
        echo "ID: ". $usuario['id']. "<br>";
        echo "Nome: ". $usuario['nome'] . "<br>";
        echo "Email: ". $usuario['email']. "<br>";
        echo "Idade: ". $usuario['idade']. "<br><br>";
    }
} catch(PDOException $e){
    echo "Erro ao consultar usuários: " . $e->getMessage();
}

?>