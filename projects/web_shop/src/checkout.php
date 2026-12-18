<?php

require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$items = [];
$total = 0;
$error = '';
$success = '';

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
        $error = 'Some quantities were adjusted to match available stock.';
    }

    $items[] = $product;
    $total += $product['price'] * $quantity;
}

$_SESSION['cart'] = $cart;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $userId = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_price) VALUES (:user_id, :total_price)');
        $stmt->execute([':user_id' => $userId, ':total_price' => $total]);
        $orderId = $pdo->lastInsertId();

        foreach ($items as $item) {
            $qty = $cart[$item['id']];
            $stmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price_at_order) VALUES (:order_id, :product_id, :quantity, :price_at_order)');
            $stmt->execute([
                ':order_id' => $orderId,
                ':product_id' => $item['id'],
                ':quantity' => $qty,
                ':price_at_order' => $item['price']
            ]);
        }

        $pdo->commit();
        $_SESSION['cart'] = [];
        $success = 'Order #' . $orderId . ' has been placed successfully.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Error placing order. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PC Parts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">PC Parts Shop</a>
        <div class="d-flex align-items-center gap-2">
            <a href="cart.php" class="btn btn-soft btn-sm">Cart (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="me-2"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="logout.php" class="btn btn-soft btn-sm">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container" style="max-width: 800px;">
    <h2 class="mb-4">Checkout</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <a href="index.php" class="btn btn-filter">Continue shopping</a>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Order summary</h5>
                <table class="table mt-3">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= $cart[$item['id']] ?></td>
                            <td>€<?= number_format($item['price'], 2) ?></td>
                            <td>€<?= number_format($item['price'] * $cart[$item['id']], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th class="price">€<?= number_format($total, 2) ?></th>
                    </tr>
                    </tfoot>
                </table>

                <form method="POST">
                    <button type="submit" name="place_order" value="1" class="btn btn-filter w-100 mt-3">Place order</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
