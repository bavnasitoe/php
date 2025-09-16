<?php 

require_once '../conexao.php';

if(!isset($_GET['id'])){
    echo "ID não informado!";
    exit;
}

$id = $_GET['id'];

$sql_query = "select * from Estudantes where id = :id";
$stmt = $pdo->prepare($sql_query);
$stmt->bindValue(":id", $id);
$stmt->execute();
$estudante = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$estudante){
    echo "Estudante não encontrado!";
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $idade = $_POST['idade'];

    $sql_update = "update Estudantes set nome = :nome, email = :email, idade = :idade where id = :id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindValue(":nome", $nome);
    $stmt_update->bindValue(":email", $email);
    $stmt_update->bindValue(":idade", $idade);
    $stmt_update->bindValue(":id", $id);

    if($stmt_update->execute()){
        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao actualizar os dados!";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estudante</title>
</head>
<body>
    <h1>Editar Estudante</h1>

    <form action="" method="post">
        <label for="nome">Nome:</label><br>
        <input type="text" name="nome" id="nome" value="<?php echo $estudante['nome']; ?>" required><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo $estudante['email']; ?>" required><br>

        <label for="idade">Idade:</label><br>
        <input type="number" name="idade" id="idade" value="<?php echo $estudante['idade']; ?>" required><br>

        <button type="submit">Actualizar</button>
    </form>
</body>
</html>