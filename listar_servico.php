<?php


include "config/conexao.php";

$pesquisa = $_GET['pesquisa'] ?? "";


$sql = "SELECT * FROM tb_servico
       WHERE nome_servico LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);


?>


<!DOCTYPE html>
<html lang="pt-BR">


<head>
    <meta charset="UTF-8">
    <title>Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>


    <div class="container">


        <h1>Bicho Bom</h1>
        <p class="subtitulo">Serviços cadastrados na loja</p>


        <div class="formulario">


            <h2>Lista de Serviçoss</h2>
            <form action="listar_servico.php" method="GET">
                <input type="text" name="pesquisa" placeholder="Pesquisar serviço...">
                <button type="submit">Pesquisar</button>
            </form>


            <table>
                <tr>
                    <th>ID</th>
                    <th>Serviço</th>
                    <th>Descrição</th>
                    <th>Preco</th>
                    <th>Data</th>
                    <th>Horário</th>
                </tr>


                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                        <td><?php echo $produto["id"]; ?></td>
                        <td><?php echo htmlspecialchars($produto["nome_servico"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["descricao"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["preco"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["data"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["horario"]); ?></td>
                    
                    </tr>


                <?php }
                ?>


            </table>


            <a href="index.php" class="botao">Voltar</a>


        </div>


    </div>


</body>
</html>