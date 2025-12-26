<?php ob_start(); ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Product</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <div class="invalid-feedback">Please provide a product name.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="cost_price" class="form-label">Cost Price (₹) *</label>
                                <input type="number" class="form-control" id="cost_price" name="cost_price" step="0.01" min="0" required>
                                <div class="invalid-feedback">Please provide a valid cost price.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="selling_price" class="form-label">Selling Price (₹) *</label>
                                <input type="number" class="form-control" id="selling_price" name="selling_price" step="0.01" min="0" required>
                                <div class="invalid-feedback">Please provide a valid selling price.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                                <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" required>
                                <div class="invalid-feedback">Please provide stock quantity.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="min_stock_level" class="form-label">Minimum Stock Level</label>
                                <input type="number" class="form-control" id="min_stock_level" name="min_stock_level" value="10" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">Product Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <small class="form-text text-muted">Supported formats: JPG, PNG, GIF (Max: 2MB)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Product
                        </button>
                        <a href="<?= url('admin/products') ?>" class="btn btn-secondary">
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
                <h5 class="mb-0">Product Guidelines</h5>
            </div>
            <div class="card-body">
                <h6><i class="fas fa-info-circle text-info"></i> Tips for adding products:</h6>
                <ul class="small">
                    <li>Use clear, descriptive product names</li>
                    <li>Ensure selling price is higher than cost price</li>
                    <li>Add detailed descriptions to help customers</li>
                    <li>Set appropriate minimum stock levels</li>
                    <li>Use high-quality product images</li>
                </ul>
                
                <h6 class="mt-3"><i class="fas fa-calculator text-success"></i> Profit Calculation:</h6>
                <div class="bg-light p-2 rounded">
                    <small>
                        <strong>Profit per unit = Selling Price - Cost Price</strong><br>
                        This will be automatically calculated for each sale.
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h6><i class="fas fa-image text-primary"></i> Image Preview</h6>
                <div id="imagePreview" class="text-center">
                    <div class="bg-light p-4 rounded">
                        <i class="fas fa-image fa-2x text-muted"></i>
                        <p class="small text-muted mt-2">No image selected</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview
document.getElementById('image').addEventListener('change', function() {
    const file = this.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;">`;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = `
            <div class="bg-light p-4 rounded">
                <i class="fas fa-image fa-2x text-muted"></i>
                <p class="small text-muted mt-2">No image selected</p>
            </div>
        `;
    }
});

// Profit calculation preview
function updateProfitPreview() {
    const costPrice = parseFloat(document.getElementById('cost_price').value) || 0;
    const sellingPrice = parseFloat(document.getElementById('selling_price').value) || 0;
    const profit = sellingPrice - costPrice;
    
    // You could add a profit preview element here
}

document.getElementById('cost_price').addEventListener('input', updateProfitPreview);
document.getElementById('selling_price').addEventListener('input', updateProfitPreview);
</script>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Add Product';
?>
<?php include 'views/layouts/admin.php'; ?>