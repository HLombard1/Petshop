<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop_maneiro</title>
</head>
<body>
    <main>
        <h1>Cadastro do Dono</h1>
        <form action="public/cadatrar.php" method="POST">

            <label for="nome">Nome:</label>
            <input type="text" name="nome">
            <br>
            <label for="email">Email:</label>
            <input type="email" name="email">
            <br>

            <a href="../index.php"><button type="submit">Cadastrar</button></a>
        </form>
    </main>
</body>
</html>