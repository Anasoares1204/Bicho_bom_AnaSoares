<?php 

include "config/conexao.php";

$nome = $_POST["nome"];
$dono = $_POST["dono"];
$especie = $_POST["especie"];
$raca = $_POST["raca"];
$sexo = $_POST["sexo"];
$idade = $_POST["idade"];
$nomeImagem = null;


if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die ("Formato não permitido. Use JPG, PNG, WEBP.");
    }
    if ($_FILES['imagem']['size'] > 2 * 1024 * 1024) {
        die("Imagem muito grande.");
    }

    $nomeImagem = uniqid("produto_") . "." . $extensao;
    move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $nomeImagem);

    }


$sql = "INSERT INTO pets(nome_pet, dono, especie, raca, sexo, idade, foto_pet)
                VALUES ('$nome', '$dono', '$especie', '$raca', '$sexo', '$idade', '$nomeImagem')";



if ($conexao->query($sql)) {
    echo "Animal cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar o animal!";
}
echo "<br><a href='cadastrar.html'>Voltar</a>";


?>