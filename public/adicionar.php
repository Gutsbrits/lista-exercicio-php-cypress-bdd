<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Adicionar Exercício</title>
</head>

<body>

    <h1>Novo Exercício</h1>

    <form action="salvar.php" method="post">
        <label>Nome do exercício:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Repetições:</label>
        <input type="number" name="repeticoes" required>

        <br><br>

        <button type="submit">Salvar</button>
    </form>

</body>

</html>