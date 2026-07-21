<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $statement = db()->prepare('DELETE FROM categories WHERE id = ?');
        $statement->execute([$id]);
    }
}
header('Location: list.php');
exit;
