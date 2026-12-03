<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="logo.jpg" alt="Logo Bicho Bom">

        <h2>Bem-vindo, <?php echo $_SESSION["usuario"]; ?>!</h2>

        <p>Você está conectado ao sistema.</p>

        <a href="servico.html">Cadastrar Serviços</a>

        <br><br>

        <a href="listar_servico.php">Servicos cadastrados</a>

        <br><br>


        <a href="cadastrar.html">Cadastrar pet</a>

        <br><br>

        <a href="listar.php">Pets cadastrados</a>

        <br><br>

        <a href="logout.php">Sair</a>

    </div>

</body>
</html>