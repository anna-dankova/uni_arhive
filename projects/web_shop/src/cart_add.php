<?php

require_once 'db.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT stock FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$stock = (int) $stmt->fetchColumn();

if ($stock > 0) {
    $current = $_SESSION['cart'][$id] ?? 0;

    if ($current < $stock) {
        $_SESSION['cart'][$id] = $current + 1;
    }
}

$back = $_GET['back'] ?? '';

if ($back !== '') {
    header('Location: ' . $back);
} else {
    header('Location: index.php');
}
exit;
