<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop_maneiro</title>
</head>
<body>
    <main>
        <h1>Cadastro do Pet</h1>
        <form action="public/cadatrar.php" method="POST">

            <label for="titulo">Animal:</label>
            <input type="text" name="titulo">
            <br>
            <label for="autor">Raca:</label>
            <input type="text" name="autor">
            <br>

            <button type="submit">Cadastrar</button>
        </form>
    </main>
</body>
</html>