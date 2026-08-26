<?php

include "../infra/conexao.php";



?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop_maneiro</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body class="pg">
    <main>
        
        <a href="../index.php"><button id="btt"><img src="../img/images-removebg-preview.png" class="bt"></button></a>
        <h1>Cadastro do Pet</h1>
        <form action="cadastrar_a.php" method="POST">

            <label for="nome">Nome:</label>
            <input type="text" name="nome">
            <br>
            <label for="animal">Animal:</label>
            <input type="text" name="animal">
            <br>
            <label for="raca">Raca:</label>
            <input type="text" name="raca">
            <br>
            <label for="idade">Idade:</label>
            <input type="text" name="idade">
            <br>

            <a href="../index.php"><button type="submit">Cadastrar</button></a>
        </form>
    </main>
</body>
</html>