<?php
require_once __DIR__ . '/config.php';
$error = '';
$name = '';
$description = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (strlen($name) < 2 || strlen($name) > 100) {
        $error = 'Ten danh muc phai dai tu 2 den 100 ky tu.';
    } else {
        $statement = db()->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
        $statement->execute([$name, $description === '' ? null : $description]);
        header('Location: list.php');
        exit;
    }
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Them danh muc</title></head><body><h1>Them danh muc</h1>
<?php if ($error !== ''): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post"><label>Ten <input name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required></label><label>Mo ta <input name="description" value="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>"></label><button>Luu</button></form><a href="list.php">Quay lai</a></body></html>
