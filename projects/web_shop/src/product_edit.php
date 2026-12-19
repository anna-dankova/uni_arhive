<?php

require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, name, description, price, stock, category_id FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
}

$name = $product ? $product['name'] : '';
$description = $product ? $product['description'] : '';
$price = $product ? $product['price'] : '';
$stock = $product ? $product['stock'] : '';
$category_id = $product ? $product['category_id'] : '';
$error = '';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');

    if ($name === '' || $description === '' || $price === '' || $stock === '' || $category_id === '') {
        $error = 'All fields are required.';
    } elseif (!is_numeric($price) || (float) $price < 0) {
        $error = 'Price must be a positive number.';
    } elseif (!ctype_digit($stock)) {
        $error = 'Stock must be a whole number.';
    } else {
        $stmt = $pdo->prepare('UPDATE products SET name = :name, description = :description, price = :price, stock = :stock, category_id = :category_id WHERE id = :id');
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':stock' => $stock,
            ':category_id' => $category_id,
            ':id' => $id
        ]);

        header('Location: admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit product - PC Parts Shop</title>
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
    <?php if (!$product): ?>
        <div class="alert alert-danger">404 - Product not found.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title mb-3">Edit product</h3>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($description) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="price" class="form-control" value="<?= htmlspecialchars($price) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="text" name="stock" class="form-control" value="<?= htmlspecialchars($stock) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-filter w-100">Save changes</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
