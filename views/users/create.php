<?php
$pageTitle = 'Create User';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create New User</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=users" class="btn btn-default">Back to Users</a>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">User Information</h3></div>
                <form method="POST">
                    <?php echo CSRF::getTokenField(); ?>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password * (min 6 characters)</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Role *</label>
                            <select name="role" id="role" class="form-control" required>
                                <option value="patient">Patient</option>
                                <option value="doctor">Doctor</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group" id="doctorFields" style="display: none;">
                            <label>Specialization</label>
                            <select name="specialization_id" class="form-control">
                                <?php foreach ($specializations as $spec): ?>
                                    <option value="<?php echo $spec['id']; ?>"><?php echo htmlspecialchars($spec['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label class="mt-2">Consultation Fee</label>
                            <input type="number" step="0.01" name="consultation_fee" class="form-control">
                            <label class="mt-2">Bio</label>
                            <textarea name="bio" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('role').addEventListener('change', function() {
    document.getElementById('doctorFields').style.display = this.value === 'doctor' ? 'block' : 'none';
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>