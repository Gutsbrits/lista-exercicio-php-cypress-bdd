<?php
require __DIR__ . '/../vendor/autoload.php';

session_start();

$lista = $_SESSION['lista'] ?? [];

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Lista de Exercícios</title>
</head>

<body>

    <h1>Exercícios</h1>

    <a href="adicionar.php">Adicionar novo exercício</a>

    <ul>
        <?php foreach ($lista as $item): ?>
            <li><?= htmlspecialchars($item['nome']) ?> — <?= $item['repeticoes'] ?> reps</li>
        <?php endforeach; ?>
    </ul>

</body>

</html>