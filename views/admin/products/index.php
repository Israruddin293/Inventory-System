<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Products Management</h1>
    <a href="<?= url('admin/products/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['success_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['error_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Cost Price</th>
                        <th>Selling Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div style="width: 50px; height: 50px;" class="bg-light d-flex align-items-center justify-content-center">
                                    <?php if ($product['image']): ?>
                                        <img src="<?= url('uploads/products/' . $product['image']) ?>" 
                                             alt="<?= htmlspecialchars($product['name']) ?>" 
                                             class="img-fluid" 
                                             style="max-width: 45px; max-height: 45px;">
                                    <?php else: ?>
                                        <i class="fas fa-image text-muted"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($product['name']) ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...</small>
                            </td>
                            <td><?= htmlspecialchars($product['category_name']) ?></td>
                            <td>₹<?= number_format($product['cost_price'], 2) ?></td>
                            <td>₹<?= number_format($product['selling_price'], 2) ?></td>
                            <td>
                                <span class="badge <?= $product['stock_quantity'] <= $product['min_stock_level'] ? 'bg-danger' : 'bg-success' ?>">
                                    <?= $product['stock_quantity'] ?>
                                </span>
                                <?php if ($product['stock_quantity'] <= $product['min_stock_level']): ?>
                                    <br><small class="text-danger">Low Stock!</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($product['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= url('admin/products/edit/' . $product['id']) ?>" 
                                       class="btn btn-outline-primary" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= url('admin/products/delete/' . $product['id']) ?>" 
                                       class="btn btn-outline-danger btn-delete" 
                                       title="Delete"
                                       data-item-name="<?= htmlspecialchars($product['name']) ?>">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5>No products found</h5>
                <p class="text-muted">Start by adding your first product.</p>
                <a href="<?= url('admin/products/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Delete confirmation
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const itemName = this.getAttribute('data-item-name');
        const deleteUrl = this.getAttribute('href');
        
        if (confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`)) {
            window.location.href = deleteUrl;
        }
    });
});
</script>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Products Management';
?>
<?php include 'views/layouts/admin.php'; ?>