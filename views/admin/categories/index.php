<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Categories Management</h1>
    <a href="/admin/categories/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Category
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
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= $category['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($category['name']) ?></strong>
                            </td>
                            <td>
                                <?= htmlspecialchars(substr($category['description'] ?? '', 0, 100)) ?>
                                <?= strlen($category['description'] ?? '') > 100 ? '...' : '' ?>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= $category['product_count'] ?> products</span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $category['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($category['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= date('M d, Y', strtotime($category['created_at'])) ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="/admin/categories/edit/<?= $category['id'] ?>" 
                                       class="btn btn-outline-primary" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($category['product_count'] == 0): ?>
                                        <a href="/admin/categories/delete/<?= $category['id'] ?>" 
                                           class="btn btn-outline-danger btn-delete" 
                                           title="Delete"
                                           data-item-name="<?= htmlspecialchars($category['name']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary" 
                                                title="Cannot delete - has products" 
                                                disabled>
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                <h5>No categories found</h5>
                <p class="text-muted">Start by adding your first category.</p>
                <a href="/admin/categories/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Category
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Category Statistics -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Categories</h6>
                        <h3><?= count($categories) ?></h3>
                    </div>
                    <i class="fas fa-tags fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Active Categories</h6>
                        <h3><?= count(array_filter($categories, fn($c) => $c['status'] === 'active')) ?></h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Products</h6>
                        <h3><?= array_sum(array_column($categories, 'product_count')) ?></h3>
                    </div>
                    <i class="fas fa-box fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Categories Management';
?>
<?php include 'views/layouts/admin.php'; ?>