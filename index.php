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

       <main class="meio">
        
            <header >
                <h1>PETSHOP</h1>
            </header>
            <section>

                <h2>
                    Escolha oque quer cadastrar
                </h2>
                <a href="public/cadatrar_pessoas.php"><button>Cadastrar Dono</button></a>
                <a href="public/cadastrar_pet.php"><button>Cadastrar Animal</button></a>
        
            </section>
            <div>
                <h2>Animais Cadastrados</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Idade</th>
                        <th>Raça</th>
                        <th>Ações</th>
                    </tr>
                    <?php while ($pet = mysqli_fetch_assoc($pets)) { ?>
                        <tr>
                            <td><?php echo $pet["id"] ?></td>
                            <td><?php echo $pet["nome"] ?></td>
                            <td><?php echo $pet["idade"] ?></td>
                            <td><?php echo $pet["raca"] ?></td>
                            <td>
                                <a href="public/editar_pet.php?id=<?php echo $pet["id"] ?>">Editar</a>
                                <a href="public/excluir_pet.php?id=<?php echo $pet["id"] ?>">Excluir</a>
                            </td>
                        </tr>
                    <?php } ?>
                </table>

            </div>
            
       </main>

    </body>

</html>