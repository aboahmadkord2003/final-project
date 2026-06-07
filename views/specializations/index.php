<?php
$pageTitle = 'Manage Specializations';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manage Specializations</h1>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-header"><h3 class="card-title">Add New Specialization</h3></div>
                        <form method="POST">
                            <?php echo CSRF::getTokenField(); ?>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Specialization Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" name="add" class="btn btn-primary">Add Specialization</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Existing Specializations</h3></div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover">
                                <thead><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
                                <tbody>
                                    <?php foreach ($specializations as $spec): ?>
                                    <tr>
                                        <td><?php echo $spec['id']; ?></td>
                                        <td><?php echo htmlspecialchars($spec['name']); ?></td>
                                        <td>
                                            <a href="index.php?page=specializations&delete=<?php echo $spec['id']; ?>&csrf_token=<?php echo CSRF::generateToken(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>