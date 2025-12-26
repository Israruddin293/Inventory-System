<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Checkout</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['debug'])): ?>
            <div class="alert alert-info">
                <strong>Debug Info:</strong><br>
                User ID: <?= $_SESSION['user_id'] ?? 'Not set' ?><br>
                Cart Items: <?= count($cartItems) ?><br>
                Total: ₹<?= number_format($total, 2) ?><br>
                Form Action: <?= url('checkout/process') ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="row align-items-center border-bottom py-2">
                                <div class="col-md-6">
                                    <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                    <small class="text-muted">Qty: <?= $item['cart_quantity'] ?></small>
                                </div>
                                <div class="col-md-3">
                                    <span>₹<?= number_format($item['selling_price'], 2) ?></span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <strong>₹<?= number_format($item['subtotal'], 2) ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="row mt-3">
                            <div class="col-md-9">
                                <strong>Total Amount:</strong>
                            </div>
                            <div class="col-md-3 text-end">
                                <strong class="text-primary h5">₹<?= number_format($total, 2) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping & Payment Details</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?= url('checkout/process') ?>">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            
                            <div class="mb-3">
                                <label for="shipping_address" class="form-label">Shipping Address *</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="4" required placeholder="Enter your complete shipping address"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Payment Method *</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                    <label class="form-check-label" for="cod">
                                        <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="online" value="online" disabled>
                                    <label class="form-check-label text-muted" for="online">
                                        <i class="fas fa-credit-card"></i> Online Payment (Coming Soon)
                                    </label>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <a href="<?= url('cart') ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Cart
                                </a>
                                <button type="submit" class="btn btn-primary flex-grow-1" id="placeOrderBtn">
                                    <i class="fas fa-check"></i> Place Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items:</span>
                            <span><?= count($cartItems) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>₹<?= number_format($total, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span class="text-success">Free</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax:</span>
                            <span>₹0.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong class="text-primary">₹<?= number_format($total, 2) ?></strong>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-body">
                        <h6><i class="fas fa-shield-alt text-success"></i> Secure Checkout</h6>
                        <small class="text-muted">Your information is protected with SSL encryption</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.getElementById('placeOrderBtn');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            // Disable button to prevent double submission
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Place Order';
            }, 10000);
        });
    }
});
</script>

<?php $content = ob_get_clean(); ?>
<?php include 'views/layouts/customer.php'; ?>