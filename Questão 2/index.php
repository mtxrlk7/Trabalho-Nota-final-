<?php 
require "database.php";
$pendentes = $db->query("SELECT * FROM tarefas WHERE concluida = 0 ORDER BY data_vencimento ASC")->fetchAll(PDO::FETCH_ASSOC);
$concluidas = $db->query("SELECT * FROM tarefas WHERE concluida = 1 ORDER BY data_vencimento ASC")->fetchAll(PDO::FETCH_ASSOC);
?><!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Tarefas</title></head><body>
<h1>Gerenciador de Tarefas</h1>
<form action="add_tarefa.php" method="POST">
<input name="descricao" placeholder="Descrição" required>
<input name="data" type="date" required>
<button>Adicionar</button>
</form>

<h2>Pendentes</h2>
<table border="1" cellpadding="5"><tr><th>ID</th><th>Descrição</th><th>Vencimento</th><th>Ações</th></tr>
<?php foreach ($pendentes as $t): ?>
<tr>
<td><?= $t['id'] ?></td><td><?= $t['descricao'] ?></td><td><?= $t['data_vencimento'] ?></td>
<td>
<form action="update_tarefa.php" method="POST" style="display:inline;"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button>Concluir</button></form>
<form action="delete_tarefa.php" method="POST" style="display:inline;"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button>Excluir</button></form>
</td>
</tr>
<?php endforeach; ?>
</table>

<h2>Concluídas</h2>
<table border="1" cellpadding="5"><tr><th>ID</th><th>Descrição</th><th>Vencimento</th></tr>
<?php foreach ($concluidas as $t): ?>
<tr style="background:#c8f7c5;">
<td><?= $t['id'] ?></td><td><?= $t['descricao'] ?></td><td><?= $t['data_vencimento'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>