<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $status = $_POST['status'] ?? '';

    $allowed = ['в планах', 'куплено'];
    if ($id > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE wishlist SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $id]);
        header('Location: index.php?msg=' . urlencode('Статус обновлён'));
        exit;
    }
}
header('Location: index.php');
exit;
