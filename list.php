<?php
require_once __DIR__ . '/config.php';
$rows = db()->query('SELECT id, name, description, created_at FROM categories ORDER BY id')->fetchAll();
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>MiniShop Categories</title></head><body>
<h1>MiniShop Categories</h1><a href="create.php">Them danh muc</a>
<table border="1"><thead><tr><th>ID</th><th>Ten</th><th>Mo ta</th><th>Thao tac</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><?= (int) $row['id'] ?></td><td><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><a href="edit.php?id=<?= (int) $row['id'] ?>">Sua</a><form action="delete.php" method="post" style="display:inline" onsubmit="return confirm('Xoa danh muc?')"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button>Xoa</button></form></td></tr><?php endforeach; ?>
</tbody></table></body></html>
