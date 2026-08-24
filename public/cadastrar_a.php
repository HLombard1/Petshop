<?php

include "../infra/conexao.php";


$animal = $_POST["animal"];
$raca = $_POST["raca"];

$sql = "INSERT INTO animais_cadastrados (animal, raca, id_cliente) VALUES ('$animal','$raca',1)";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>