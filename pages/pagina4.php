<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto CRUD com PHP</title>
</head>
<body>
    <h2>Excluir aluno</h2>
    <form method="POST" action="../actions/excluir.php">
        <label for="codigo">Codigo: </label>
        <input type="number" name="codigo" required><br><br>
        <button type="submit">Excluir</button>
    </form>

    