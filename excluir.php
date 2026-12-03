<?php

include "config/conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM tb_produtos WHERE id = $id";

if ($conexao->query($sql)) {
    echo "✅Animal excluído com sucesso!";
} else {
    echo "❌Erro ao excluir o animal!";
}
echo "<br><a href='listar.php'>Voltar</a>";
?>