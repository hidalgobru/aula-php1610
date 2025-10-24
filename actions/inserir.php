<?php
  
  require '../config/conexao.php';

  $nome = $_POST["nome"];
  $idade = (int)$_POST["idade"];
  $email = $_POST["email"];

  $sql = "INSERT INTO ALUNO (NOME, IDADE, EMAIL) VALUES (?, ?, ?);";

  $stm = $conexao->prepare($sql);

  $stm->bind_param("sis", $nome, $idade, $email);

  if($stm->execute())
    echo "Aluno cadastrado com sucesso!";
  else
    echo "Erro ao cadastrar aluno.";
  
  $stm->close();

  $conexao->close();

  echo "<br><br>";
  echo '<a href="../index.php">Voltar</a>';
?>