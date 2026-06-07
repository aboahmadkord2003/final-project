<?php
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manage Users</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=users&action=create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New User
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <select id="roleFilter" class="form-control">
                                <option value="">All Roles</option>
                                <option value="admin" <?php echo ($_GET['role'] ?? '') == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="doctor" <?php echo ($_GET['role'] ?? '') == 'doctor' ? 'selected' : ''; ?>>Doctor</option>
                                <option value="patient" <?php echo ($_GET['role'] ?? '') == 'patient' ? 'selected' : ''; ?>>Patient</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Status</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="badge badge-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'doctor' ? 'info' : 'success'); ?>"><?php echo $user['role']; ?></span></td>
                                <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $user['is_active'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="index.php?page=users&action=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <form method="POST" action="index.php?page=users&action=toggle" style="display: inline;">
                                        <?php echo CSRF::getTokenField(); ?>
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-<?php echo $user['is_active'] ? 'warning' : 'success'; ?>">
                                            <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($users)): ?>
                            <tr><td colspan="7" class="text-center">No users found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <?php if ($paginator->hasPrev()): ?>
                        <a href="?page=users&role=<?php echo urlencode($_GET['role'] ?? ''); ?>&p=<?php echo $paginator->prevPage(); ?>" class="btn btn-default">Previous</a>
                    <?php endif; ?>
                    <span class="mx-2">Page <?php echo $paginator->currentPage(); ?> of <?php echo $paginator->totalPages(); ?></span>
                    <?php if ($paginator->hasNext()): ?>
                        <a href="?page=users&role=<?php echo urlencode($_GET['role'] ?? ''); ?>&p=<?php echo $paginator->nextPage(); ?>" class="btn btn-default">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('roleFilter').addEventListener('change', function() {
    window.location.href = 'index.php?page=users&role=' + this.value;
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>