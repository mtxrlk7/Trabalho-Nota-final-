<?php
require "database.php";
if (!empty($_POST['id'])) {
    $stmt = $db->prepare("UPDATE tarefas SET concluida = 1 WHERE id = :id");
    $stmt->bindParam(":id", $_POST['id']);
    $stmt->execute();
}
header("Location: index.php");
exit;
?>