<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Inventory Management</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stockUpdateModal">
        <i class="fas fa-plus"></i> Update Stock
    </button>
</div>

<!-- Low Stock Alert -->
<?php if (!empty($lowStockProducts)): ?>
<div class="alert alert-warning">
    <h6><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</h6>
    <p class="mb-0"><?= count($lowStockProducts) ?> products are running low on stock. Please restock soon.</p>
</div>
<?php endif; ?>

<!-- Inventory Overview -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Products</h6>
                        <h3><?= count($products) ?></h3>
                    </div>
                    <i class="fas fa-box fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>In Stock</h6>
                        <h3><?= count(array_filter($products, fn($p) => $p['stock_quantity'] > $p['min_stock_level'])) ?></h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Low Stock</h6>
                        <h3><?= count($lowStockProducts) ?></h3>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Out of Stock</h6>
                        <h3><?= count(array_filter($products, fn($p) => $p['stock_quantity'] == 0)) ?></h3>
                    </div>
                    <i class="fas fa-times-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Products Inventory Table -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Products Inventory</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Min Level</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($product['name']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($product['category_name']) ?></td>
                            <td>
                                <span class="badge <?= $product['stock_quantity'] <= $product['min_stock_level'] ? 'bg-danger' : 'bg-success' ?>">
                                    <?= $product['stock_quantity'] ?>
                                </span>
                            </td>
                            <td><?= $product['min_stock_level'] ?></td>
                            <td>
                                <?php if ($product['stock_quantity'] == 0): ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php elseif ($product['stock_quantity'] <= $product['min_stock_level']): ?>
                                    <span class="badge bg-warning">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary update-stock-btn" 
                                        data-product-id="<?= $product['id'] ?>"
                                        data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                        data-current-stock="<?= $product['stock_quantity'] ?>">
                                    <i class="fas fa-edit"></i> Update Stock
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Inventory Logs -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Recent Inventory Changes</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Previous</th>
                        <th>New Stock</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventoryLogs as $log): ?>
                        <tr>
                            <td><?= date('M d, Y g:i A', strtotime($log['created_at'])) ?></td>
                            <td><?= htmlspecialchars($log['product_name']) ?></td>
                            <td>
                                <span class="badge bg-<?= $log['type'] === 'stock_in' ? 'success' : 'warning' ?>">
                                    <?= $log['type'] === 'stock_in' ? 'Stock In' : 'Stock Out' ?>
                                </span>
                            </td>
                            <td><?= $log['quantity'] ?></td>
                            <td><?= $log['previous_stock'] ?></td>
                            <td><?= $log['new_stock'] ?></td>
                            <td><?= htmlspecialchars($log['notes'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($inventoryLogs)): ?>
            <div class="text-center py-3">
                <p class="text-muted">No inventory changes recorded yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stock Update Modal -->
<div class="modal fade" id="stockUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="stockUpdateForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <input type="hidden" name="product_id" id="modal_product_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <input type="text" class="form-control" id="modal_product_name" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Current Stock</label>
                        <input type="text" class="form-control" id="modal_current_stock" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Operation Type</label>
                        <select class="form-select" name="type" id="type" required>
                            <option value="">Select Operation</option>
                            <option value="stock_in">Stock In (Add)</option>
                            <option value="stock_out">Stock Out (Remove)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" id="quantity" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="Optional notes about this stock change"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateStock()">Update Stock</button>
            </div>
        </div>
    </div>
</div>

<script>
// Handle update stock button clicks
document.querySelectorAll('.update-stock-btn').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        const productName = this.getAttribute('data-product-name');
        const currentStock = this.getAttribute('data-current-stock');
        
        document.getElementById('modal_product_id').value = productId;
        document.getElementById('modal_product_name').value = productName;
        document.getElementById('modal_current_stock').value = currentStock;
        
        const modal = new bootstrap.Modal(document.getElementById('stockUpdateModal'));
        modal.show();
    });
});

// Update stock function
function updateStock() {
    const form = document.getElementById('stockUpdateForm');
    const formData = new FormData(form);
    
    fetch('/admin/inventory/update-stock', {
        method: 'POST',
        body: formData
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
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An error occurred. Please try again.');
    });
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('stockUpdateModal'));
    modal.hide();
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
$pageTitle = 'Inventory Management';
?>
<?php include 'views/layouts/admin.php'; ?>