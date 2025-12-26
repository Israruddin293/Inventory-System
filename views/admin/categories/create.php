<?php ob_start(); ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Category</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback">Please provide a category name.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter category description (optional)"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Category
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
                <h5 class="mb-0">Category Guidelines</h5>
            </div>
            <div class="card-body">
                <h6><i class="fas fa-info-circle text-info"></i> Tips for categories:</h6>
                <ul class="small">
                    <li>Use clear, descriptive names</li>
                    <li>Keep names concise but meaningful</li>
                    <li>Add descriptions to help customers understand</li>
                    <li>Set status to active to make visible to customers</li>
                    <li>Categories can be edited later if needed</li>
                </ul>
                
                <h6 class="mt-3"><i class="fas fa-lightbulb text-warning"></i> Examples:</h6>
                <div class="bg-light p-2 rounded">
                    <small>
                        <strong>Good names:</strong><br>
                        • Fresh Vegetables<br>
                        • Dairy Products<br>
                        • Beverages<br>
                        • Snacks & Confectionery
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Add Category';
?>
<?php include 'views/layouts/admin.php'; ?>