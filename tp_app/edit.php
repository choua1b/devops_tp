<?php 
require_once 'db.php';

$task = null; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM tasks WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $task = $stmt->fetch(PDO::FETCH_ASSOC); 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    
    $sql = "UPDATE tasks SET titre = :titre, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':titre', $titre);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        header('Location: index.php');
        exit(); 
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier la tâche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Modifier la tâche</h1>
    <form action="edit.php?id=<?= $task['id'] ?>" method="POST">
        <input type="hidden" name="id" value="<?= $task['id'] ?>">

        <input type="text" name="titre" value="<?= htmlspecialchars($task['titre']) ?>" required>
        <br><br>
        <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>
        <br><br>
        <button type="submit">Enregistrer les modifications</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>