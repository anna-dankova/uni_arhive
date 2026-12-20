<?php

require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$id = (int) ($_POST['id'] ?? 0);
$token = $_POST['csrf'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';

if (
        $_SERVER['REQUEST_METHOD'] !== 'POST'
        || $token === ''
        || $sessionToken === ''
        || $token !== $sessionToken
) {
    $error = 'Invalid request.';
} else {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');

    try {
        $stmt->execute([':id' => $id]);
        $success = 'Product has been deleted.';
    } catch (Exception $e) {
        $error = 'This product is used in orders and cannot be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete product - PC Parts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">PC Parts Shop</a>
        <div class="d-flex align-items-center gap-2">
            <a href="admin.php" class="btn btn-soft btn-sm">Admin panel</a>
            <a href="logout.php" class="btn btn-soft btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container" style="max-width: 600px;">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <a href="admin.php" class="btn btn-filter">&larr; Back to admin panel</a>
</div>
</body>
</html>
