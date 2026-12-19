<?php

require_once 'db.php';

$id = (int) ($_GET['order_id'] ?? 0);

$stmt = $pdo->prepare('SELECT id FROM orders WHERE id = :id');
$stmt->execute([':id' => $id]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you - PC Parts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">PC Parts Shop</a>
        <a href="index.php" class="btn btn-soft btn-sm">Catalog</a>
    </div>
</nav>

<div class="container" style="max-width: 600px;">
    <?php if (!$order): ?>
        <div class="alert alert-danger">404 - Order not found.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h2 class="card-title">Hvala za naročilo</h2>
                <p class="fs-5 mt-3">Order number: <span class="price fw-bold">#<?= htmlspecialchars($order['id']) ?></span></p>
                <p class="text-success fw-semibold">Plačilo bo dodano pozneje</p>
                <a href="index.php" class="btn btn-filter mt-3">Continue shopping</a>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
