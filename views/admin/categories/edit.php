<?php ob_start(); ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Category</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
                        <div class="invalid-feedback">Please provide a category name.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?= $category['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $category['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Category
                        </button>
                        <a href="/admin/categories" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Category Information</h5>
            </div>
            <div class="card-body">
                <h6><i class="fas fa-info-circle text-info"></i> Category Details:</h6>
                <ul class="list-unstyled small">
                    <li><strong>ID:</strong> <?= $category['id'] ?></li>
                    <li><strong>Created:</strong> <?= date('M d, Y g:i A', strtotime($category['created_at'])) ?></li>
                    <li><strong>Last Updated:</strong> <?= date('M d, Y g:i A', strtotime($category['updated_at'])) ?></li>
                </ul>
                
                <h6 class="mt-3"><i class="fas fa-exclamation-triangle text-warning"></i> Important:</h6>
                <div class="bg-light p-2 rounded">
                    <small>
                        • Changing status to "Inactive" will hide this category from customers<br>
                        • Products in this category will still be accessible via direct links<br>
                        • Category cannot be deleted if it contains products
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Edit Category';
?>
<?php include 'views/layouts/admin.php'; ?>