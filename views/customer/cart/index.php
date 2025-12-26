<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Shopping Cart</h2>
        
        <?php if (empty($cartItems)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h4>Your cart is empty</h4>
                <p class="text-muted">Add some products to your cart to continue shopping.</p>
                <a href="<?= url('products') ?>" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="row align-items-center border-bottom py-3">
                                    <div class="col-md-2">
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 80px;">
                                            <?php if ($item['image']): ?>
                                                <img src="<?= url('uploads/products/' . $item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid" style="max-height: 70px;">
                                            <?php else: ?>
                                                <i class="fas fa-image text-muted"></i>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($item['category_name'] ?? '') ?></small>
                                        <br>
                                        <small class="text-success">In Stock: <?= $item['stock_quantity'] ?></small>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="fw-bold">₹<?= number_format($item['selling_price'], 2) ?></span>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(<?= $item['id'] ?>, <?= $item['cart_quantity'] - 1 ?>)">-</button>
                                            <input type="number" class="form-control text-center cart-quantity" 
                                                   value="<?= $item['cart_quantity'] ?>" 
                                                   min="1" 
                                                   max="<?= $item['stock_quantity'] ?>"
                                                   data-product-id="<?= $item['id'] ?>">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(<?= $item['id'] ?>, <?= $item['cart_quantity'] + 1 ?>)">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <span class="fw-bold">₹<?= number_format($item['subtotal'], 2) ?></span>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-sm btn-outline-danger remove-from-cart" 
                                                data-product-id="<?= $item['id'] ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>₹<?= number_format($total, 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span class="text-success">Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary">₹<?= number_format($total, 2) ?></strong>
                            </div>
                            
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="<?= url('checkout') ?>" class="btn btn-primary w-100 mb-2">
                                    <i class="fas fa-credit-card"></i> Proceed to Checkout
                                </a>
                            <?php else: ?>
                                <a href="<?= url('login') ?>" class="btn btn-primary w-100 mb-2">
                                    <i class="fas fa-sign-in-alt"></i> Login to Checkout
                                </a>
                            <?php endif; ?>
                            
                            <a href="<?= url('products') ?>" class="btn btn-outline-primary w-100">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) {
        if (confirm('Remove this item from cart?')) {
            removeFromCart(productId);
        }
        return;
    }
    
    const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '<?= $csrf_token ?>';
    
    fetch('<?= url('cart/update') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${newQuantity}&csrf_token=${csrfToken}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to update cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

function removeFromCart(productId) {
    const csrfToken = '<?= $csrf_token ?>';
    
    fetch('<?= url('cart/remove') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&csrf_token=${csrfToken}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to remove item from cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

// Handle remove buttons
document.querySelectorAll('.remove-from-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        if (confirm('Are you sure you want to remove this item from cart?')) {
            removeFromCart(productId);
        }
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php include 'views/layouts/customer.php'; ?>