<h1>Lista de Estudantes</h1>
<a href="/estudantes/create">Criar Novo</a>
<ul>
    <?php foreach ($estudantes as $estudante): ?>
        <li>
            <?= $estudante['nome'] ?> 
            <a href="/estudantes/show/<?= $estudante['id'] ?>">Ver</a>
            <a href="/estudantes/edit/<?= $estudante['id'] ?>">Editar</a>
            <a href="/estudantes/delete/<?= $estudante['id'] ?>">Excluir</a>
        </li>
    <?php endforeach; ?>
</ul>
