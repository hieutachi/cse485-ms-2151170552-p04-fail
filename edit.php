<?php
require_once __DIR__ . '/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Khong tim thay danh muc.');
}
$statement = db()->prepare('SELECT id, name, description FROM categories WHERE id = ?');
$statement->execute([$id]);
$category = $statement->fetch();
if (!$category) {
    http_response_code(404);
    exit('Khong tim thay danh muc.');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (strlen($name) < 2 || strlen($name) > 100) {
        $error = 'Ten danh muc phai dai tu 2 den 100 ky tu.';
    } else {
        try {
            $update = db()->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
            $update->execute([$name, $description === '' ? null : $description, 0]);
            header('Location: list.php');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'Ten danh muc da ton tai.';
            } else {
                throw $exception;
            }
        }
    }
    $category['name'] = $name;
    $category['description'] = $description;
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Sua danh muc</title></head><body><h1>Sua danh muc</h1>
<?php if ($error !== ''): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="id" value="<?= (int) $id ?>"><label>Ten <input name="name" value="<?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>" required></label><label>Mo ta <input name="description" value="<?= htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></label><button>Cap nhat</button></form><a href="list.php">Quay lai</a></body></html>
