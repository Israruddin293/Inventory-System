<?php ob_start(); ?>

<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="bg-primary text-white p-5 rounded">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4">Welcome to Our Store</h1>
                    <p class="lead">Fresh groceries, vegetables, and more delivered to your doorstep</p>
                    <a href="<?= url('products') ?>" class="btn btn-light btn-lg">Shop Now</a>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-shopping-basket fa-5x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="mb-4">Shop by Category</h2>
        <div class="row">
            <?php foreach ($categories as $category): ?>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-tag fa-3x text-primary mb-3"></i>
                            <h5 class="card-title"><?= htmlspecialchars($category['name']) ?></h5>
                            <p class="card-text"><?= $category['product_count'] ?> products</p>
                            <a href="<?= url('category/' . $category['id']) ?>" class="btn btn-outline-primary">Browse</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="mb-4">Featured Products</h2>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <?php if ($product['image']): ?>
                                <img src="<?= url('uploads/products/' . $product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid" style="max-height: 180px;">
                            <?php else: ?>
                                <i class="fas fa-image fa-3x text-muted"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title"><?= htmlspecialchars($product['name']) ?></h6>
                            <p class="card-text text-muted small"><?= htmlspecialchars($product['category_name']) ?></p>
                            <p class="card-text flex-grow-1"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 text-primary mb-0">₹<?= number_format($product['selling_price'], 2) ?></span>
                                    <small class="text-muted">Stock: <?= $product['stock_quantity'] ?></small>
                                </div>
                                <?php if ($product['stock_quantity'] > 0): ?>
                                    <button class="btn btn-primary btn-sm w-100 add-to-cart" 
                                            data-product-id="<?= $product['id'] ?>" 
                                            data-product-name="<?= htmlspecialchars($product['name']) ?>">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center">
            <a href="<?= url('products') ?>" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<script>
// Add to cart functionality
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            const csrfToken = '<?= $csrf_token ?? '' ?>';
            
            fetch('<?= url('cart/add') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=1&csrf_token=${csrfToken}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', `${productName} added to cart!`);
                    // Update cart badge if exists
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('danger', data.message || 'Failed to add product to cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'An error occurred. Please try again.');
            });
        });
    });
});

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>

<?php include 'views/layouts/customer.php'; ?>