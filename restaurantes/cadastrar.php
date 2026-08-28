<?php

require_once "../config/conexao.php";

if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];

    $sql = "INSERT INTO restaurantes
            (nome, categoria, telefone, endereco)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param( "ssss", $nome, $categoria, $telefone, $endereco );

    if ($stmt->execute()) {
        header("Location: ../index.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Restaurante</title>
</head>

<body>

<h1>Cadastrar Restaurante</h1>

<form method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" required>

    <br><br>

    <label>Categoria:</label><br>
    <input type="text" name="categoria" required>

    <br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" required>

    <br><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco" required>

    <br><br>

    <button type="submit" name="cadastrar">
        Cadastrar
    </button>

</form>

<br>

<a href="../index.php">Voltar</a>

</body>
</html>