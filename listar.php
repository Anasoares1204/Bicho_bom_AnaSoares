<?php


include "config/conexao.php";

$pesquisa = $_GET['pesquisa'] ?? "";


$sql = "SELECT * FROM pets
       WHERE nome_pet LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);


?>


<!DOCTYPE html>
<html lang="pt-BR">


<head>
    <meta charset="UTF-8">
    <title>Animais | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>


    <div class="container">


        <h1>Bicho Bom</h1>
        <p class="subtitulo">Animais cadastrados na loja</p>


        <div class="formulario">


            <h2>Lista de Animais</h2>
            <form action="listar.php" method="GET">
                <input type="text" name="pesquisa" placeholder="Pesquisar animal...">
                <button type="submit">Pesquisar</button>
            </form>


            <table>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Animal</th>
                    <th>Dono</th>
                    <th>Espécie</th>
                    <th>Sexo</th>
                    <th>Idade</th>
                    <th>Raça</th>
                </tr>


                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                    <tr>
                        <td><?php echo $produto["id_pet"]; ?></td>
                    <td>
                        <?php if ($produto["foto_pet"]): ?>
                            <img width="70px" src="uploads/<?= $produto["foto_pet"] ?>" 
                            <?php else: ?>
                                <span>Sem imagem</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($produto["nome_pet"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["dono"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["especie"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["sexo"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["idade"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["raca"]); ?></td>
    
                    </tr>


                <?php }
                ?>


            </table>


            <a href="cadastrar.html" class="botao">Voltar</a>
            
            <a href="index.php" class="botao">Início</a>


        </div>


    </div>


</body>
</html>