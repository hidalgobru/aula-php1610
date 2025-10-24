<?php
  
  require '../config/conexao.php';

  $codigo = (int)$_POST["codigo"];

  $sql = "DELETE FROM ALUNO WHERE CODIGO = ?;";

  $stm = $conexao->prepare($sql);

  $stm->bind_param("i", $codigo);

  if($stm->execute())
    echo "Aluno removido com sucesso!";
  else
    echo "Erro ao remover aluno.";
  
  $stm->close();

  $conexao->close();

  echo "<br><br>";
  echo '<a href="../index.php">Voltar</a>';
?>