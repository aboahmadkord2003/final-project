<?php
$pageTitle = 'Appointments Report';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Appointments Report</h1>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Filter Report</h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="row">
                        <input type="hidden" name="page" value="reports">
                        <input type="hidden" name="action" value="appointments">
                        <input type="hidden" name="generate" value="1">
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" 
                                       value="<?php echo htmlspecialchars($_GET['start_date'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>End Date <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" 
                                       value="<?php echo htmlspecialchars($_GET['end_date'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Doctor</label>
                                <select name="doctor_id" class="form-control">
                                    <option value="">All Doctors</option>
                                    <?php foreach ($doctors as $doc): ?>
                                        <option value="<?php echo $doc['id']; ?>" 
                                            <?php echo ($_GET['doctor_id'] ?? '') == $doc['id'] ? 'selected' : ''; ?>>
                                            Dr. <?php echo htmlspecialchars($doc['doctor_name']); ?> - <?php echo htmlspecialchars($doc['specialization_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="pending" <?php echo ($_GET['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo ($_GET['status'] ?? '') == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="completed" <?php echo ($_GET['status'] ?? '') == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">Generate Report</button>
                            <?php if (isset($_GET['generate']) && !empty($appointments)): ?>
                                <button type="submit" name="export" value="csv" class="btn btn-success">Export to CSV</button>
                            <?php endif; ?>
                            <a href="index.php?page=reports&action=appointments" class="btn btn-default">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <?php if (isset($_GET['generate'])): ?>
                <?php if (!empty($appointments)): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Report Results (<?php echo count($appointments); ?> appointments found)</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Patient Name</th>
                                        <th>Doctor Name</th>
                                        <th>Specialization</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $status_counts = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
                                    foreach ($appointments as $apt): 
                                        $status_counts[$apt['status']] = ($status_counts[$apt['status']] ?? 0) + 1;
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                        <td><?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                        <td><?php echo htmlspecialchars($apt['specialization_name']); ?></td>
                                        <td><?php echo $apt['appt_date']; ?></td>
                                        <td><?php echo $apt['appt_time']; ?></td>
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
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <th colspan="5">Summary:</th>
                                        <th colspan="2">
                                            Pending: <?php echo $status_counts['pending']; ?> | 
                                            Confirmed: <?php echo $status_counts['confirmed']; ?> | 
                                            Completed: <?php echo $status_counts['completed']; ?> | 
                                            Cancelled: <?php echo $status_counts['cancelled']; ?>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                <?php elseif (isset($_GET['generate'])): ?>
                    <div class="alert alert-info">No appointments found for the selected criteria.</div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Select date range and click "Generate Report" to view appointments.
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>