<?php ob_start(); ?>

<!-- Search and Filter Section -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" class="d-flex">
            <input type="text" class="form-control me-2" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
        </form>
    </div>
    <div class="col-md-4">
        <select class="form-select" onchange="filterByCategory(this.value)">
            <option value="">All Categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>" <?= $selectedCategory == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?> (<?= $category['product_count'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Products Grid -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <?php if (!empty($search)): ?>
                Search Results for "<?= htmlspecialchars($search) ?>"
            <?php elseif (!empty($selectedCategory)): ?>
                <?php 
                $categoryName = '';
                foreach ($categories as $cat) {
                    if ($cat['id'] == $selectedCategory) {
                        $categoryName = $cat['name'];
                        break;
                    }
                }
                ?>
                <?= htmlspecialchars($categoryName) ?> Products
            <?php else: ?>
                All Products
            <?php endif; ?>
            <small class="text-muted">(<?= count($products) ?> products found)</small>
        </h2>
        
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h4>No products found</h4>
                <p class="text-muted">Try adjusting your search or browse different categories.</p>
                <a href="<?= url('products') ?>" class="btn btn-primary">View All Products</a>
            </div>
        <?php else: ?>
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
                                <h6 class="card-title">
                                    <a href="<?= url('product/' . $product['id']) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                </h6>
                                <p class="card-text text-muted small"><?= htmlspecialchars($product['category_name']) ?></p>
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
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function filterByCategory(categoryId) {
    if (categoryId) {
        window.location.href = '<?= url('category') ?>/' + categoryId;
    } else {
        window.location.href = '<?= url('products') ?>';
    }
}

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

<?php $content = ob_get_clean(); ?>
<?php include 'views/layouts/customer.php'; ?>