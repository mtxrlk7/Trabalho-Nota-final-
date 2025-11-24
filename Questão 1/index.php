<?php 
require "database.php";
$livros = $db->query("SELECT * FROM livros ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?><!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Livraria</title></head><body>
<h1>Livraria</h1>
<form action="add_book.php" method="POST">
<input name="titulo" placeholder="Título" required>
<input name="autor" placeholder="Autor" required>
<input name="ano" type="number" placeholder="Ano" required>
<button>Adicionar</button>
</form>
<table border="1" cellpadding="5"><tr><th>ID</th><th>Título</th><th>Autor</th><th>Ano</th><th>Ações</th></tr>
<?php foreach ($livros as $l): ?>
<tr>
<td><?= $l['id'] ?></td><td><?= $l['titulo'] ?></td><td><?= $l['autor'] ?></td><td><?= $l['ano'] ?></td>
<td><form action="delete_book.php" method="POST"><input type="hidden" name="id" value="<?= $l['id'] ?>"><button>Excluir</button></form></td>
</tr>
<?php endforeach; ?>
</table></body></html>