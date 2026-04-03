<?php
require_once 'db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INT auto_increment primary key,
    titre varchar(255) not null,
    description text null
    )");

$tasks = $pdo->query('SELECT * FROM tasks') -> fetchAll(PDO :: FETCH_ASSOC);
?>
<link rel="stylesheet" href="style.css">

<h1>Task Manager</h1>
<form action="add.php" method="post">
    <input type="text" name="titre" placeholder="Nouvelle tache">
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit">Ajouter</button>
</form>

<ul>
    <?php
    foreach ($tasks as $task) : ?>
        <li>
            <h2><?= htmlspecialchars($task['titre']) ?></h2>
            <p><?= htmlspecialchars($task['description']) ?></p>
            <a href = "supp.php?id= <?= $task['id'] ?>">Supprimer</a>    
            <a href = "edit.php?id= <?= $task['id'] ?>">Modifier</a>

        </li>
    <?php endforeach; ?>
</ul>
