<?php
session_start();

$nome = trim($_POST['nome']);
$reps = (int) $_POST['repeticoes'];

$_SESSION['lista'][] = [
    'nome' => $nome,
    'repeticoes' => $reps
];

header('Location: index.php');
exit;
