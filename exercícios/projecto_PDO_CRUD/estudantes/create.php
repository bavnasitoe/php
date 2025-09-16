<?php

require_once '../conexao.php';

$nome = $email = $idade = ""; 
$erro = "";

if($_SERVER["REQUEST_METHOD"]== "POST"){
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $idade = trim($_POST['idade']);

    if(empty($nome) || empty($email) || empty($idade)){
        $erro = "Por favor, preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erro = "Por favor, insira um e-mail válido.";
    } elseif(!is_numeric($idade) || $idade <= 0){
        $erro = "Por favor, insira uma idade válida.";
    } else {

        $sql_query = "insert into Estudantes (nome, email, idade) values (:nome, :email, :idade)";

        $stmt = $pdo->prepare($sql_query);

        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':idade', $idade);

        if($stmt->execute()){
            header("Location: index.php");
            exit();
        } else {
            $erro = "Erro ao salvar os dados. Tente novamente.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Estudante</title>
</head>
<body>
    
<h1>Adicionar Novo Estudante</h1>
<a href="index.php">Voltar para a Lista</a>

<?php if(!empty($erro)): ?>
    <p style="color: red;"><?= htmlspecialchars($erro); ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome); ?>"><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email); ?>"><br><br>

        <label for="idade">Idade:</label><br>
        <input type="number" id="idade" name="idade" value="<?= htmlspecialchars($idade); ?>"><br><br>

        <button type="submit">salvar</button>

    </form>

</body>
</html>