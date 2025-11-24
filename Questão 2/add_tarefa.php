<?php
require "database.php";
if (!empty($_POST['descricao']) && !empty($_POST['data'])) {
    $stmt = $db->prepare("INSERT INTO tarefas (descricao, data_vencimento) VALUES (:d, :dt)");
    $stmt->bindParam(":d", $_POST['descricao']);
    $stmt->bindParam(":dt", $_POST['data']);
    $stmt->execute();
}
header("Location: index.php");
exit;
?>