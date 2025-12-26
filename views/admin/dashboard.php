<?php ob_start(); ?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card sales">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-muted">Total Sales</h6>
                        <h3 class="text-success">₹<?= number_format($stats['total_sales'], 2) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card profit">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-muted">Total Profit</h6>
                        <h3 class="text-primary">₹<?= number_format($stats['total_profit'], 2) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-coins fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card revenue">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-muted">Daily Revenue</h6>
                        <h3 class="text-danger">₹<?= number_format($stats['daily_revenue'], 2) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-day fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card orders">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-muted">Total Orders</h6>
                        <h3 class="text-warning"><?= $stats['total_orders'] ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Revenue Card -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Monthly Revenue</h5>
            </div>
            <div class="card-body">
                <h2 class="text-info">₹<?= number_format($stats['monthly_revenue'], 2) ?></h2>
                <p class="text-muted">Revenue for <?= date('F Y') ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= url('admin/products/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                    <a href="<?= url('admin/categories') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-tags"></i> Manage Categories
                    </a>
                    <a href="<?= url('admin/orders') ?>" class="btn btn-outline-success">
                        <i class="fas fa-shopping-cart"></i> View Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
<?php if (!empty($lowStockProducts)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Current Stock</th>
                                <th>Min Level</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockProducts as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= htmlspecialchars($product['category_name']) ?></td>
                                <td>
                                    <span class="badge bg-danger"><?= $product['stock_quantity'] ?></span>
                                </td>
                                <td><?= $product['min_stock_level'] ?></td>
                                <td>
                                    <a href="<?= url('admin/products/edit/' . $product['id']) ?>" class="btn btn-sm btn-outline-primary">
                                        Update Stock
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">System Overview</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <i class="fas fa-box fa-3x text-primary mb-2"></i>
                        <h6>Products</h6>
                        <p class="text-muted">Manage your inventory</p>
                    </div>
                    <div class="col-md-3">
                        <i class="fas fa-users fa-3x text-success mb-2"></i>
                        <h6>Customers</h6>
                        <p class="text-muted">View customer accounts</p>
                    </div>
                    <div class="col-md-3">
                        <i class="fas fa-chart-bar fa-3x text-warning mb-2"></i>
                        <h6>Reports</h6>
                        <p class="text-muted">Sales and inventory reports</p>
                    </div>
                    <div class="col-md-3">
                        <i class="fas fa-cog fa-3x text-info mb-2"></i>
                        <h6>Settings</h6>
                        <p class="text-muted">System configuration</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
$pageTitle = 'Dashboard';
?>
<?php include 'views/layouts/admin.php'; ?>