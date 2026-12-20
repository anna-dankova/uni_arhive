<?php

require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products API - PC Parts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">PC Parts Shop</a>
        <div class="d-flex align-items-center gap-2">
            <a href="cart.php" class="btn btn-soft btn-sm">Cart (<span id="cartCount"><?= array_sum($_SESSION['cart'] ?? []) ?></span>)</a>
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
    <h2 class="mb-4">Products from API</h2>
    <div id="products" class="row row-cols-1 row-cols-md-3 g-4"></div>
</div>

<script>
    function escapeHtml(text) {
        return String(text).replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;').replaceAll('"', '&quot;');
    }

    document.getElementById('products').addEventListener('click', function (event) {
        if (!event.target.classList.contains('add-to-cart')) {
            return;
        }
        let id = event.target.dataset.id;
        fetch('cart_add.php?id=' + id).then(function () {
            let counter = document.getElementById('cartCount');
            counter.textContent = parseInt(counter.textContent, 10) + 1;
        });
    });

    fetch('api/products.php')
        .then(function (response) {
            return response.json();
        })
        .then(function (products) {
            let html = '';
            products.forEach(function (product) {
                html += '<div class="col"><div class="card h-100 shadow-sm"><div class="card-body d-flex flex-column">';
                html += '<span class="badge badge-category mb-2">Category ID: ' + escapeHtml(product.category_id) + '</span>';
                html += '<h5 class="card-title">' + escapeHtml(product.name) + '</h5>';
                html += '<p class="card-text">' + escapeHtml(product.description) + '</p>';
                html += '<p class="fs-5 fw-bold price mb-2">&euro;' + Number(product.price).toFixed(2) + '</p>';
                if (product.stock > 0) {
                    html += '<p class="mb-3 stock-in">In stock: ' + product.stock + '</p>';
                    html += '<button type="button" class="btn btn-filter mt-auto add-to-cart" data-id="' + product.id + '">Add to cart</button>';
                } else {
                    html += '<p class="mb-3 text-danger">Out of stock</p>';
                }
                html += '</div></div></div>';
            });
            document.getElementById('products').innerHTML = html;
        })
        .catch(function () {
            document.getElementById('products').innerHTML = '<div class="alert alert-danger">Could not load products.</div>';
        });
</script>
</body>
</html>
