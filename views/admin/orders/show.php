<?php ob_start(); ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order #<?= htmlspecialchars($order['order_number']) ?></h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Customer:</strong><br>
                        <?= htmlspecialchars($order['user_name']) ?><br>
                        <small class="text-muted"><?= htmlspecialchars($order['user_email']) ?></small>
                    </div>
                    <div class="col-md-6">
                        <strong>Order Date:</strong><br>
                        <?= date('F d, Y \a\t g:i A', strtotime($order['created_at'])) ?>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Status:</strong><br>
                        <select class="form-select form-select-sm d-inline-block w-auto status-update" 
                                data-order-id="<?= $order['id'] ?>"
                                data-csrf-token="<?= $csrf_token ?>">
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <strong>Payment Status:</strong><br>
                        <select class="form-select form-select-sm d-inline-block w-auto payment-status-update" 
                                data-order-id="<?= $order['id'] ?>"
                                data-csrf-token="<?= $csrf_token ?>">
                            <option value="pending" <?= $order['payment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                            <option value="failed" <?= $order['payment_status'] === 'failed' ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>Shipping Address:</strong><br>
                    <div class="bg-light p-3 rounded">
                        <?= nl2br(htmlspecialchars($order['shipping_address'])) ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Quantity</th>
                                <th>Total Cost</th>
                                <th>Total Price</th>
                                <th>Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                                    </td>
                                    <td>₹<?= number_format($item['unit_cost_price'], 2) ?></td>
                                    <td>₹<?= number_format($item['unit_selling_price'], 2) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td>₹<?= number_format($item['total_cost'], 2) ?></td>
                                    <td>₹<?= number_format($item['total_price'], 2) ?></td>
                                    <td class="text-success">
                                        <strong>₹<?= number_format($item['profit'], 2) ?></strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-active">
                            <tr>
                                <th colspan="4">Totals:</th>
                                <th>₹<?= number_format(array_sum(array_column($order['items'], 'total_cost')), 2) ?></th>
                                <th>₹<?= number_format($order['total_amount'], 2) ?></th>
                                <th class="text-success">₹<?= number_format($order['total_profit'], 2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Items:</span>
                    <span><?= count($order['items']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Quantity:</span>
                    <span><?= array_sum(array_column($order['items'], 'quantity')) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Cost:</span>
                    <span>₹<?= number_format(array_sum(array_column($order['items'], 'total_cost')), 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Amount:</span>
                    <span><strong>₹<?= number_format($order['total_amount'], 2) ?></strong></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span><strong>Total Profit:</strong></span>
                    <span class="text-success"><strong>₹<?= number_format($order['total_profit'], 2) ?></strong></span>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        Profit Margin: <?= $order['total_amount'] > 0 ? number_format(($order['total_profit'] / $order['total_amount']) * 100, 1) : 0 ?>%
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Order Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item active">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Order Placed</strong>
                            <br><small><?= date('M d, Y g:i A', strtotime($order['created_at'])) ?></small>
                        </div>
                    </div>
                    
                    <div class="timeline-item <?= in_array($order['status'], ['processing', 'delivered']) ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i>
                        <div>
                            <strong>Processing</strong>
                            <br><small>Order is being prepared</small>
                        </div>
                    </div>
                    
                    <div class="timeline-item <?= $order['status'] === 'delivered' ? 'active' : '' ?>">
                        <i class="fas fa-check"></i>
                        <div>
                            <strong>Delivered</strong>
                            <br><small>Order completed</small>
                        </div>
                    </div>
                    
                    <?php if ($order['status'] === 'cancelled'): ?>
                    <div class="timeline-item active">
                        <i class="fas fa-times text-danger"></i>
                        <div>
                            <strong class="text-danger">Cancelled</strong>
                            <br><small>Order was cancelled</small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h6><i class="fas fa-tools"></i> Quick Actions</h6>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary btn-sm" onclick="printOrder()">
                        <i class="fas fa-print"></i> Print Order
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="contactCustomer()">
                        <i class="fas fa-envelope"></i> Contact Customer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
    opacity: 0.5;
}

.timeline-item.active {
    opacity: 1;
}

.timeline-item:before {
    content: '';
    position: absolute;
    left: -22px;
    top: 0;
    width: 2px;
    height: 100%;
    background: #dee2e6;
}

.timeline-item:last-child:before {
    display: none;
}

.timeline-item i {
    position: absolute;
    left: -30px;
    top: 0;
    width: 16px;
    height: 16px;
    background: #fff;
    border: 2px solid #dee2e6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8px;
}

.timeline-item.active i {
    border-color: #0d6efd;
    color: #0d6efd;
}
</style>

<script>
// Status update functionality
document.querySelector('.status-update').addEventListener('change', function() {
    const orderId = this.getAttribute('data-order-id');
    const status = this.value;
    const csrfToken = this.getAttribute('data-csrf-token');
    
    if (confirm(`Are you sure you want to change the order status to "${status}"?`)) {
        fetch('<?= url('admin/orders/update-status') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}&status=${status}&csrf_token=${csrfToken}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showAlert('danger', data.message);
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('danger', 'An error occurred. Please try again.');
            location.reload();
        });
    } else {
        location.reload();
    }
});

// Payment status update functionality
document.querySelector('.payment-status-update').addEventListener('change', function() {
    const orderId = this.getAttribute('data-order-id');
    const paymentStatus = this.value;
    const csrfToken = this.getAttribute('data-csrf-token');
    
    if (confirm(`Are you sure you want to change the payment status to "${paymentStatus}"?`)) {
        fetch('<?= url('admin/orders/update-payment-status') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}&payment_status=${paymentStatus}&csrf_token=${csrfToken}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showAlert('danger', data.message);
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('danger', 'An error occurred. Please try again.');
            location.reload();
        });
    } else {
        location.reload();
    }
});

function printOrder() {
    window.print();
}

function contactCustomer() {
    const email = '<?= htmlspecialchars($order['user_email']) ?>';
    const subject = 'Regarding Order #<?= htmlspecialchars($order['order_number']) ?>';
    window.location.href = `mailto:${email}?subject=${encodeURIComponent(subject)}`;
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Order Details';
?>
<?php include 'views/layouts/admin.php'; ?>