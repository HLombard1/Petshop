<?php

$host = "localhost";
$usuario = "root";
$senha = "root";
$banco = "petshop";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("erro na conexao com o banco: " . $conexao ->connect_error);
};

$conexao->set_charset("utf8mb4");