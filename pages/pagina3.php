<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto CRUD com PHP</title>
</head>
<body>
    <h2>Atualizar aluno</h2>
    <form method="POST" action="../actions/atualizar.php">
        <label for="codigo">Codigo: </label>
        <input type="number" name="codigo" required><br><br>
        <label for="nome">Nome: </label>
        <input type="text" name="nome"><br><br>
        <label for="idade">Idade: </label>
        <input type="number" name="idade"><br><br>
        <label for="email">E-mail: </label>
        <input type="email" name="email"><br><br>
        <button type="submit">Atualizar</button>
    </form>

    