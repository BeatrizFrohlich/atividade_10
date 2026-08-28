<?php

require_once "../config/conexao.php";

$clientes = $conn->query("SELECT * FROM cliente ORDER BY nome");
$restaurantes = $conn->query("SELECT * FROM restaurante ORDER BY nome");

if (isset($_POST['cadastrar'])) {

    $cliente_id = $_POST['cliente_id'];
    $restaurante_id = $_POST['restaurante_id'];
    $data_pedido = $_POST['data_pedido'];
    $valor = $_POST['valor'];
    $status = $_POST['status'];

    $sql = "INSERT INTO pedido
            (cliente_id, restaurante_id, data_pedido, valor, status)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iisds",
        $cliente_id,
        $restaurante_id,
        $data_pedido,
        $valor,
        $status
    );

    if ($stmt->execute()) {
        header("Location: ../index.php");
        exit;
    } else {
        echo "Erro ao cadastrar pedido.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pedido</title>
</head>

<body>

<h1>Cadastrar Pedido</h1>

<form method="POST">

    <label>Cliente:</label><br>
    <select name="cliente_id" required>
        <option value="">Selecione um cliente</option>
        <?php while ($cliente = $clientes->fetch_assoc()) { ?>
            <option value="<?= $cliente['id'] ?>">
                <?= htmlspecialchars($cliente['nome']) ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Restaurante:</label><br>
    <select name="restaurante_id" required>
        <option value="">Selecione um restaurante</option>
        <?php while ($restaurante = $restaurantes->fetch_assoc()) { ?>
            <option value="<?= $restaurante['id'] ?>">
                <?= htmlspecialchars($restaurante['nome']) ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Data do pedido:</label><br>
    <input type="date" name="data_pedido" required>

    <br><br>

    <label>Valor:</label><br>
    <input type="number"
           name="valor"
           step="0.01"
           min="0"
           required>

    <br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="Em preparo">Em preparo</option>
        <option value="Recebido">Recebido</option>
        <option value="Saiu para entrega">Saiu para entrega</option>
        <option value="Entregue">Entregue</option>
        <option value="Cancelado">Cancelado</option>
    </select>

    <br><br>

    <button type="submit" name="cadastrar">
        Cadastrar Pedido
    </button>

</form>

<br>
<a href="../index.php">Voltar</a>

</body>
</html>