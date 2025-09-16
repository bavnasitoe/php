<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens</title>
</head>
<body>
    <h1>Deixe a sua mensagem</h1>
    <form action="salvar_mensagem.php" method="post">
        <label for="mensagem">mensagem:</label><br>
        <textarea name="mensagem" id="mensagem" rows="4" cols="50" required></textarea><br><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>