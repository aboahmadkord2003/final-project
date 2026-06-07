<?php
$pageTitle = 'My Appointments';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">My Appointments</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=appointments&action=book" class="btn btn-primary"><i class="fas fa-plus"></i> Book Appointment</a>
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
                            <select id="statusFilter" class="form-control">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo ($_GET['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo ($_GET['status'] ?? '') == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo ($_GET['status'] ?? '') == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <thead><tr><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Reason</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($appointments as $apt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['specialization_name']); ?></td>
                                <td><?php echo $apt['appt_date']; ?></td>
                                <td><?php echo $apt['appt_time']; ?></td>
                                <td><span class="badge badge-<?php echo $apt['status'] == 'pending' ? 'warning' : ($apt['status'] == 'confirmed' ? 'info' : ($apt['status'] == 'completed' ? 'success' : 'danger')); ?>"><?php echo $apt['status']; ?></span></td>
                                <td><?php echo htmlspecialchars($apt['reason'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($apt['status'] == 'pending'): ?>
                                    <form method="POST" action="index.php?page=appointments&action=updateStatus" style="display:inline">
                                        <?php echo CSRF::getTokenField(); ?>
                                        <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel appointment?')">Cancel</button>
                                    </form>
                                    <?php endif; ?>
                                    <?php if ($apt['status'] == 'completed'): ?>
                                        <a href="index.php?page=prescriptions" class="btn btn-sm btn-info">View Prescription</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('statusFilter').addEventListener('change', function() {
    window.location.href = 'index.php?page=appointments&status=' + this.value;
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>