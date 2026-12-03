<?php

include "config/conexao.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$dono = $_POST["dono"];
$especie = $_POST["especie"];
$raca = $_POST["raca"];
$sexo = $_POST["sexo"];
$idade = $_POST["idade"];



$sql = "UPDATE tb_produtos SET 
        nome = '$nome', 
        dono = '$dono', 
        especie = '$especie',  
        raca = '$raca', 
        sexo = '$sexo', 
        idade = '$idade'
        WHERE id = $id";

if ($conexao->query($sql)) {
    echo "✅Cadastro atualizado com sucesso!";
} else {
    echo "❌Erro ao atualizar o cadastro!";
}
echo "<br><a href='listar.php'>Voltar</a>";
