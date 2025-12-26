<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Users Management</h1>
    <div class="d-flex gap-2">
        <select class="form-select" id="statusFilter" onchange="filterUsers(this.value)">
            <option value="">All Users</option>
            <option value="active">Active</option>
            <option value="blocked">Blocked</option>
        </select>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr data-status="<?= $user['status'] ?>">
                            <td><?= $user['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($user['name']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['phone'] ?? 'N/A') ?></td>
                            <td>
                                <?= date('M d, Y', strtotime($user['created_at'])) ?>
                                <br>
                                <small class="text-muted"><?= date('g:i A', strtotime($user['created_at'])) ?></small>
                            </td>
                            <td>
                                <select class="form-select form-select-sm status-update" 
                                        data-user-id="<?= $user['id'] ?>"
                                        data-csrf-token="<?= $csrf_token ?>">
                                    <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="blocked" <?= $user['status'] === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" 
                                        onclick="viewUserDetails(<?= $user['id'] ?>)" 
                                        title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($users)): ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5>No users found</h5>
                <p class="text-muted">Registered users will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- User Statistics -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Users</h6>
                        <h3><?= count($users) ?></h3>
                    </div>
                    <i class="fas fa-users fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Active Users</h6>
                        <h3><?= count(array_filter($users, fn($u) => $u['status'] === 'active')) ?></h3>
                    </div>
                    <i class="fas fa-user-check fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Blocked Users</h6>
                        <h3><?= count(array_filter($users, fn($u) => $u['status'] === 'blocked')) ?></h3>
                    </div>
                    <i class="fas fa-user-times fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="userDetailsContent">
                <!-- User details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
// Status update functionality
document.querySelectorAll('.status-update').forEach(select => {
    select.addEventListener('change', function() {
        const userId = this.getAttribute('data-user-id');
        const status = this.value;
        const csrfToken = this.getAttribute('data-csrf-token');
        
        if (confirm(`Are you sure you want to ${status === 'blocked' ? 'block' : 'activate'} this user?`)) {
            fetch('/admin/users/update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `user_id=${userId}&status=${status}&csrf_token=${csrfToken}`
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
        } else {
            // Revert the select value
            location.reload();
        }
    });
});

// Filter users by status
function filterUsers(status) {
    const rows = document.querySelectorAll('#usersTable tbody tr');
    
    rows.forEach(row => {
        if (status === '' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// View user details
function viewUserDetails(userId) {
    // In a real application, you would fetch user details via AJAX
    // For now, we'll show a placeholder
    const modal = new bootstrap.Modal(document.getElementById('userDetailsModal'));
    document.getElementById('userDetailsContent').innerHTML = `
        <div class="text-center">
            <i class="fas fa-user fa-3x text-muted mb-3"></i>
            <p>User details functionality would be implemented here.</p>
            <p class="text-muted">This could include order history, account details, etc.</p>
        </div>
    `;
    modal.show();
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
$pageTitle = 'Users Management';
?>
<?php include 'views/layouts/admin.php'; ?>