<?php ob_start(); ?>

<!-- Category Header -->
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= url('products') ?>">Products</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($currentCategory['name']) ?></li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3"><?= htmlspecialchars($currentCategory['name']) ?></h1>
                <?php if ($currentCategory['description']): ?>
                    <p class="text-muted"><?= htmlspecialchars($currentCategory['description']) ?></p>
                <?php endif; ?>
            </div>
            <div class="text-muted">
                <?= count($products) ?> products found
            </div>
        </div>
    </div>
</div>

<!-- Products Grid -->
<div class="row">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h4>No products in this category</h4>
                <p class="text-muted">This category doesn't have any products yet. Check back later or browse other categories.</p>
                <a href="<?= url('products') ?>" class="btn btn-primary">Browse All Products</a>
            </div>
        </div>
    <?php else: ?>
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
                        <h6 class="card-title">
                            <a href="<?= url('product/' . $product['id']) ?>" class="text-decoration-none">
                                <?= htmlspecialchars($product['name']) ?>
                            </a>
                        </h6>
                        <p class="card-text flex-grow-1"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="h5 text-primary mb-0">₹<?= number_format($product['selling_price'], 2) ?></span>
                                <small class="text-muted">Stock: <?= $product['stock_quantity'] ?></small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= url('product/' . $product['id']) ?>" class="btn btn-outline-primary btn-sm flex-grow-1">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <?php if ($product['stock_quantity'] > 0): ?>
                                    <button class="btn btn-primary btn-sm add-to-cart" 
                                            data-product-id="<?= $product['id'] ?>" 
                                            data-product-name="<?= htmlspecialchars($product['name']) ?>">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Other Categories -->
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-4">Other Categories</h3>
        <div class="row">
            <?php foreach ($categories as $category): ?>
                <?php if ($category['id'] != $currentCategory['id']): ?>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-tag fa-2x text-primary mb-3"></i>
                                <h6 class="card-title"><?= htmlspecialchars($category['name']) ?></h6>
                                <p class="card-text text-muted small"><?= $category['product_count'] ?> products</p>
                                <a href="<?= url('category/' . $category['id']) ?>" class="btn btn-outline-primary btn-sm">Browse</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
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