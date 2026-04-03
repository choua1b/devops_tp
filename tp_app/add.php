<?php
require_once 'db.php';

if (isset($_POST['titre']) && isset($_POST['description'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];

    $sql = "INSERT INTO tasks (titre, description) VALUES (:titre, :description)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':titre', $titre);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    }
    header('Location: index.php');
?>
