<?php

include "../infra/conexao.php";

$nome = $_POST["nome"];
$animal = $_POST["animal"];
$raca = $_POST["raca"];
$idade = $_POST["idade"];

$sql = "INSERT INTO animais_cadastrados (nome, animal, raca, idade) VALUES ('$nome','$animal','$raca','$idade')";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>

//tu esqueceu de botar o forms de onde ele vai puxar a informação por isso que ele ta dando esse erro. Essa porr ta querendo puxar o valor mas n tem o forms pra ele puxar.