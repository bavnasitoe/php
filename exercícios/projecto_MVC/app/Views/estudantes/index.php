<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Estudantes</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h1>Lista de Estudantes</h1>

    <?php if (!empty($estudantes)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Idade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudantes as $estudante): ?>
                    <tr>
                        <td><?= htmlspecialchars($estudante['id']); ?></td>
                        <td><?= htmlspecialchars($estudante['nome']); ?></td>
                        <td><?= htmlspecialchars($estudante['email']); ?></td>
                        <td><?= htmlspecialchars($estudante['idade']); ?></td>
                        <td>
                            <a href="/estudantes/read/<?= $estudante['id']; ?>">Ver</a> |
                            <a href="/estudantes/update/<?= $estudante['id']; ?>">Editar</a> |
                            <a href="/estudantes/delete/<?= $estudante['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Não há estudantes cadastrados.</p>
    <?php endif; ?>
</body>

</html>
