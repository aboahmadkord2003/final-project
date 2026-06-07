<?php
$pageTitle = 'My Schedule - Doctor Dashboard';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">My Schedule</h1>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <!-- Today's Appointments -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day"></i> Today's Appointments (<?php echo date('Y-m-d'); ?>)
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($todayAppointments)): ?>
                                <tr><td colspan="4" class="text-center">No appointments for today</td></tr>
                            <?php else: ?>
                                <?php foreach ($todayAppointments as $apt): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                        <td><?php echo date('g:i A', strtotime($apt['appt_time'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                echo $apt['status'] == 'pending' ? 'warning' : 
                                                    ($apt['status'] == 'confirmed' ? 'info' : 
                                                    ($apt['status'] == 'completed' ? 'success' : 'danger')); 
                                            ?>">
                                                <?php echo ucfirst($apt['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" action="index.php?page=appointments&action=updateStatus" style="display:inline-block">
                                                <?php echo CSRF::getTokenField(); ?>
                                                <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                                
                                                <?php if ($apt['status'] == 'pending'): ?>
                                                    <button type="submit" name="status" value="confirmed" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check"></i> Confirm
                                                    </button>
                                                    <button type="submit" name="status" value="cancelled" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">
                                                        <i class="fas fa-times"></i> Cancel
                                                    </button>
                                                <?php elseif ($apt['status'] == 'confirmed'): ?>
                                                    <button type="submit" name="status" value="completed" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-stethoscope"></i> Complete
                                                    </button>
                                                    <button type="submit" name="status" value="cancelled" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">
                                                        <i class="fas fa-times"></i> Cancel
                                                    </button>
                                                <?php elseif ($apt['status'] == 'completed'): ?>
                                                    <?php
                                                    // التحقق إذا كانت الوصفة موجودة مسبقاً
                                                    $prescriptionModel = new PrescriptionModel();
                                                    $existingPrescription = $prescriptionModel->findByAppointmentId($apt['id']);
                                                    ?>
                                                    <?php if (!$existingPrescription): ?>
                                                        <a href="index.php?page=prescriptions&action=add&appointment_id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="fas fa-prescription"></i> Add Prescription
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-check-circle"></i> Prescription Added
                                                        </span>
                                                        <a href="index.php?page=prescriptions&action=download&id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-secondary">
                                                            <i class="fas fa-download"></i> View
                                                        </a>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- All Appointments -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list"></i> All Appointments</h3>
                    <div class="card-tools">
                        <select id="statusFilter" class="form-control form-control-sm" style="width: 150px;">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo ($_GET['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo ($_GET['status'] ?? '') == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="completed" <?php echo ($_GET['status'] ?? '') == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($appointments)): ?>
                                <tr><td colspan="6" class="text-center">No appointments found</td></tr>
                            <?php else: ?>
                                <?php foreach ($appointments as $apt): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                        <td><?php echo $apt['appt_date']; ?></td>
                                        <td><?php echo date('g:i A', strtotime($apt['appt_time'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                echo $apt['status'] == 'pending' ? 'warning' : 
                                                    ($apt['status'] == 'confirmed' ? 'info' : 
                                                    ($apt['status'] == 'completed' ? 'success' : 'danger')); 
                                            ?>">
                                                <?php echo ucfirst($apt['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($apt['reason'] ?? '-'); ?></td>
                                        <td>
                                            <form method="POST" action="index.php?page=appointments&action=updateStatus" style="display:inline-block">
                                                <?php echo CSRF::getTokenField(); ?>
                                                <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                                
                                                <?php if ($apt['status'] == 'pending'): ?>
                                                    <button type="submit" name="status" value="confirmed" class="btn btn-sm btn-success">Confirm</button>
                                                <?php elseif ($apt['status'] == 'confirmed'): ?>
                                                    <button type="submit" name="status" value="completed" class="btn btn-sm btn-primary">Complete</button>
                                                <?php elseif ($apt['status'] == 'completed'): ?>
                                                    <?php
                                                    $prescriptionModel = new PrescriptionModel();
                                                    $existingPrescription = $prescriptionModel->findByAppointmentId($apt['id']);
                                                    ?>
                                                    <?php if (!$existingPrescription): ?>
                                                        <a href="index.php?page=prescriptions&action=add&appointment_id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-info">
                                                            Add Prescription
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-success">✓ Prescription added</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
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