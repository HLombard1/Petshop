<?php

include "infra/conexao.php";
$pets = mysqli_query($conexao, "SELECT  * FROM animais_cadastrados");

?>

<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Petshop_maneiro</title>
        <link rel="stylesheet" href="style/style.css">
    </head>

    <body class="pg">

        <header>
            <h1>PETSHOP</h1>
        </header>

        <main>

            <h2>
                Escolha oque quer cadastrar
            </h2>

            <a href="public/cadatrar_pessoas.php"><button>Cadastrar Dono</button></a>
            <a href="public/cadastrar_pet.php"><button>Cadastrar Animal</button></a>
            

        </main>
        
    </body>

</html>