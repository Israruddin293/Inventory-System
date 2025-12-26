<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Orders Management</h1>
    <div class="d-flex gap-2">
        <select class="form-select" id="statusFilter" onchange="filterOrders(this.value)">
            <option value="">All Orders</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Profit</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr data-status="<?= $order['status'] ?>">
                            <td>
                                <strong><?= htmlspecialchars($order['order_number']) ?></strong>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($order['user_name']) ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($order['user_email']) ?></small>
                            </td>
                            <td>
                                <?= date('M d, Y', strtotime($order['created_at'])) ?>
                                <br>
                                <small class="text-muted"><?= date('g:i A', strtotime($order['created_at'])) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= $order['total_items'] ?? 'N/A' ?> items</span>
                            </td>
                            <td>
                                <strong>₹<?= number_format($order['total_amount'], 2) ?></strong>
                            </td>
                            <td>
                                <strong class="text-success">₹<?= number_format($order['total_profit'], 2) ?></strong>
                            </td>
                            <td>
                                <select class="form-select form-select-sm status-update" 
                                        data-order-id="<?= $order['id'] ?>"
                                        data-csrf-token="<?= $csrf_token ?>">
                                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                    <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm payment-status-update" 
                                        data-order-id="<?= $order['id'] ?>"
                                        data-csrf-token="<?= $csrf_token ?>">
                                    <option value="pending" <?= $order['payment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                                    <option value="failed" <?= $order['payment_status'] === 'failed' ? 'selected' : '' ?>>Failed</option>
                                </select>
                            </td>
                            <td>
                                <a href="<?= url('admin/orders/' . $order['id']) ?>" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h5>No orders found</h5>
                <p class="text-muted">Orders will appear here once customers start placing them.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Order Statistics -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Pending Orders</h6>
                        <h3><?= count(array_filter($orders, fn($o) => $o['status'] === 'pending')) ?></h3>
                    </div>
                    <i class="fas fa-clock fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Processing</h6>
                        <h3><?= count(array_filter($orders, fn($o) => $o['status'] === 'processing')) ?></h3>
                    </div>
                    <i class="fas fa-cog fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Delivered</h6>
                        <h3><?= count(array_filter($orders, fn($o) => $o['status'] === 'delivered')) ?></h3>
                    </div>
                    <i class="fas fa-check fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Cancelled</h6>
                        <h3><?= count(array_filter($orders, fn($o) => $o['status'] === 'cancelled')) ?></h3>
                    </div>
                    <i class="fas fa-times fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Status update functionality
document.querySelectorAll('.status-update').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.getAttribute('data-order-id');
        const status = this.value;
        const csrfToken = this.getAttribute('data-csrf-token');
        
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
                // Update the row's data-status attribute
                this.closest('tr').setAttribute('data-status', status);
            } else {
                showAlert('danger', data.message);
                // Revert the select value
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('danger', 'An error occurred. Please try again.');
            location.reload();
        });
    });
});

// Payment status update functionality
document.querySelectorAll('.payment-status-update').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.getAttribute('data-order-id');
        const paymentStatus = this.value;
        const csrfToken = this.getAttribute('data-csrf-token');
        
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
            } else {
                showAlert('danger', data.message);
                // Revert the select value
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('danger', 'An error occurred. Please try again.');
            location.reload();
        });
    });
});

// Filter orders by status
function filterOrders(status) {
    const rows = document.querySelectorAll('#ordersTable tbody tr');
    
    rows.forEach(row => {
        if (status === '' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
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
$pageTitle = 'Orders Management';
?>
<?php include 'views/layouts/admin.php'; ?>