<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = :id");
        $stmt->execute([':id' => $id]);
        header('Location: index.php?msg=' . urlencode('Удалено'));
        exit;
    }
}
header('Location: index.php');
exit;
