<?php


require_once 'db.php';

$cart = $_SESSION['cart'] ?? [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        unset($cart[$id]);
    }

    if ($action === 'update') {
        $cart[$id] = max(1, (int) ($_POST['quantity'] ?? 1));
    }
}

$items = [];
$total = 0;

foreach ($cart as $id => $quantity) {
    $stmt = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();

    if (!$product) {
        unset($cart[$id]);
        continue;
    }

    if ($quantity > $product['stock']) {
        $quantity = $product['stock'];
        $cart[$id] = $quantity;
        $error = 'Quantity is limited by stock.';
    }

    $items[] = $product;
    $total += $product['price'] * $quantity;
}

$_SESSION['cart'] = $cart;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - PC Parts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">PC Parts Shop</a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-soft btn-sm">Catalog</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="me-2"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="logout.php" class="btn btn-soft btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-soft btn-sm">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Your cart</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="alert alert-info">Your cart is empty.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td class="price">&euro;<?= number_format($item['price'], 2) ?></td>
                            <td style="max-width: 200px;">
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="action" value="update">
                                    <input type="number" name="quantity" min="1" value="<?= $cart[$item['id']] ?>" class="form-control form-control-sm qty-input">
                                    <button type="submit" class="btn btn-details btn-sm">Update</button>
                                </form>
                            </td>
                            <td class="price">&euro;<?= number_format($item['price'] * $cart[$item['id']], 2) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-soft btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th class="price">&euro;<?= number_format($total, 2) ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <a href="index.php" class="btn btn-soft">Continue shopping</a>
        <a href="checkout.php" class="btn btn-filter">Checkout</a>
    <?php endif; ?>
</div>
</body>
</html>
