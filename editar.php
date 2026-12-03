<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_produtos WHERE id = $id";

$resultado = $conexao->query($sql);

$produto = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Animal | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>

        <p class="subtitulo">Editar animal</p>

        <div class="formulario">

            <h2>Alterar Animal</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $produto["id"]; ?>">

                <label for="nome">Nome do animal:</label>

                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($produto["nome"]); ?>"
                       required>

                <label for="especie">Espécie:</label>

                <input type="text" id="especie" name="especie"
                       value="<?php echo htmlspecialchars($produto["especie"]); ?>"
                       required>

                <label for="raca">Raça:</label>

                <input type="text" id="raca" name="raca"
                       value="<?php echo htmlspecialchars($produto["raca"]); ?>"
                       required>

                <label for="sexo">Sexo:</label>

                <input type="text" id="sexo" name="sexo"
                       value="<?php echo htmlspecialchars($produto["sexo"]); ?>"
                       required>

                <label for="idade">Idade:</label>

                <input type="text" id="idade" name="idade"
                       value="<?php echo htmlspecialchars($produto["idade"]); ?>"
                       required>

                        Periféricos
                    </option>

                    <option value="Componentes"
                        <?php if ($produto["categoria"] == "Componentes") echo "selected"; ?>>
                        Componentes
                    </option>

                    <option value="Monitores"
                        <?php if ($produto["categoria"] == "Monitores") echo "selected"; ?>>
                        Monitores
                    </option>

                    <option value="Acessórios"
                        <?php if ($produto["categoria"] == "Acessórios") echo "selected"; ?>>
                        Acessórios
                    </option>

                </select>

                <label for="preco">Preço de venda (R$):</label>

                <input type="number" id="preco" name="preco"
                       min="0.01" step="0.01"
                       value="<?php echo $produto["preco"]; ?>"
                       required>

                <label for="quantidade">Quantidade em estoque:</label>

                <input type="number" id="quantidade" name="quantidade"
                       min="0"
                       value="<?php echo $produto["qdt"]; ?>"
                       required>

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>