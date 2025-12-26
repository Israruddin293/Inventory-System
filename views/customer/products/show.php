<?php ob_start(); ?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                <div class="product-image" style="height: 400px;">
                    <?php if ($product['image']): ?>
                        <img src="<?= url('uploads/products/' . $product['image']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="img-fluid" 
                             style="max-height: 380px; object-fit: contain;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                            <i class="fas fa-image fa-5x text-muted"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="product-details">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= url('products') ?>">Products</a></li>
                    <li class="breadcrumb-item"><a href="<?= url('category/' . $product['category_id']) ?>"><?= htmlspecialchars($product['category_name']) ?></a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
                </ol>
            </nav>
            
            <h1 class="h3 mb-3"><?= htmlspecialchars($product['name']) ?></h1>
            
            <div class="mb-3">
                <span class="badge bg-secondary"><?= htmlspecialchars($product['category_name']) ?></span>
            </div>
            
            <div class="mb-4">
                <span class="h2 text-primary">₹<?= number_format($product['selling_price'], 2) ?></span>
            </div>
            
            <div class="mb-4">
                <h5>Description</h5>
                <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>
            
            <div class="mb-4">
                <div class="row">
                    <div class="col-6">
                        <strong>Availability:</strong><br>
                        <?php if ($product['stock_quantity'] > 0): ?>
                            <span class="text-success">
                                <i class="fas fa-check-circle"></i> In Stock (<?= $product['stock_quantity'] ?> available)
                            </span>
                        <?php else: ?>
                            <span class="text-danger">
                                <i class="fas fa-times-circle"></i> Out of Stock
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="col-6">
                        <strong>SKU:</strong><br>
                        <span class="text-muted">PRD-<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></span>
                    </div>
                </div>
            </div>
            
            <?php if ($product['stock_quantity'] > 0): ?>
                <div class="mb-4">
                    <form class="add-to-cart-form">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        
                        <div class="row align-items-end">
                            <div class="col-4">
                                <label for="quantity" class="form-label">Quantity:</label>
                                <input type="number" 
                                       class="form-control" 
                                       id="quantity" 
                                       name="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="<?= $product['stock_quantity'] ?>">
                            </div>
                            <div class="col-8">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="mb-4">
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="fas fa-times"></i> Out of Stock
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="mb-4">
                <div class="d-flex gap-2">
                    <a href="<?= url('products') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                    <a href="<?= url('category/' . $product['category_id']) ?>" class="btn btn-outline-primary">
                        <i class="fas fa-list"></i> More in <?= htmlspecialchars($product['category_name']) ?>
                    </a>
                </div>
            </div>
            
            <div class="card bg-light">
                <div class="card-body">
                    <h6><i class="fas fa-truck"></i> Delivery Information</h6>
                    <ul class="list-unstyled mb-0 small">
                        <li><i class="fas fa-check text-success"></i> Free delivery on orders above ₹500</li>
                        <li><i class="fas fa-check text-success"></i> Cash on delivery available</li>
                        <li><i class="fas fa-check text-success"></i> Easy returns within 7 days</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-4">Related Products</h3>
        <div class="row">
            <!-- This would typically show products from the same category -->
            <div class="col-12">
                <p class="text-muted">
                    <a href="<?= url('category/' . $product['category_id']) ?>" class="btn btn-outline-primary">
                        View all products in <?= htmlspecialchars($product['category_name']) ?>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('.add-to-cart-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const productId = formData.get('product_id');
    const quantity = formData.get('quantity');
    const csrfToken = formData.get('csrf_token');
    const productName = '<?= htmlspecialchars($product['name']) ?>';
    
    fetch('<?= url('cart/add') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}&csrf_token=${csrfToken}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', `${productName} added to cart!`);
            // Update cart badge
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

<?php $content = ob_get_clean(); ?>
<?php include 'views/layouts/customer.php'; ?>