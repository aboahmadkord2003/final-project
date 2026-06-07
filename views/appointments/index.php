<?php
$pageTitle = 'My Prescriptions';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1 class="m-0">My Prescriptions</h1></div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Doctor</th><th>Date</th><th>Diagnosis</th><th>Medications</th><th>Notes</th><th>Download</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prescriptions as $presc): ?>
                            <tr>
                                <td>Dr. <?php echo htmlspecialchars($presc['doctor_name']); ?></td>
                                <td><?php echo $presc['appt_date']; ?></td>
                                <td><?php echo htmlspecialchars(substr($presc['diagnosis'], 0, 50)) . (strlen($presc['diagnosis']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(substr($presc['medications'], 0, 50)) . (strlen($presc['medications']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(substr($presc['notes'] ?? '', 0, 50)) . (strlen($presc['notes'] ?? '') > 50 ? '...' : ''); ?></td>
                                <td>
                                    <?php if ($presc['file_path']): ?>
                                        <a href="index.php?page=prescriptions&action=download&id=<?php echo $presc['appointment_id']; ?>" class="btn btn-sm btn-primary">Download PDF</a>
                                    <?php else: ?>
                                        <span class="text-muted">No file</span>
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

<?php require_once __DIR__ . '/../partials/footer.php'; ?>