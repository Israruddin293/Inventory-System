<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Order Details</h2>
            <a href="<?= url('orders') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order #<?= htmlspecialchars($order['order_number']) ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Order Date:</strong><br>
                                <?= date('F d, Y \a\t g:i A', strtotime($order['created_at'])) ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong><br>
                                <?php
                                $statusClass = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                ?>
                                <span class="badge bg-<?= $statusClass[$order['status']] ?> fs-6">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Payment Status:</strong><br>
                                <?php
                                $paymentClass = [
                                    'pending' => 'warning',
                                    'paid' => 'success',
                                    'failed' => 'danger'
                                ];
                                ?>
                                <span class="badge bg-<?= $paymentClass[$order['payment_status']] ?> fs-6">
                                    <?= ucfirst($order['payment_status']) ?>
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Total Amount:</strong><br>
                                <span class="h5 text-primary">₹<?= number_format($order['total_amount'], 2) ?></span>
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
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                                            </td>
                                            <td>₹<?= number_format($item['unit_selling_price'], 2) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td><strong>₹<?= number_format($item['total_price'], 2) ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-active">
                                        <th colspan="3">Total Amount:</th>
                                        <th>₹<?= number_format($order['total_amount'], 2) ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item <?= in_array($order['status'], ['pending', 'processing', 'delivered']) ? 'active' : '' ?>">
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
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-body">
                        <h6><i class="fas fa-headset"></i> Need Help?</h6>
                        <p class="small text-muted">Contact our customer support for any questions about your order.</p>
                        <button class="btn btn-outline-primary btn-sm w-100">Contact Support</button>
                    </div>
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

<?php $content = ob_get_clean(); ?>
<?php include 'views/layouts/customer.php'; ?>