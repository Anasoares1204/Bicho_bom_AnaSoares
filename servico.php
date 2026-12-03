<?php 

include "config/conexao.php";

$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$data = $_POST["data"];
$hora = $_POST["hora"];
$preco = $_POST["preco"];

$sql = "INSERT INTO tb_servico(nome_servico, descricao, preco, data, horario)
                        VALUES ('$nome', '$descricao', '$preco', '$data', '$hora')";

if ($conexao->query($sql)) {
    echo "Serviço cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar o serviço!";
}
echo "<br><a href='index.php'>Voltar</a>";


?>