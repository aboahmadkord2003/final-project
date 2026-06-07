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
                <div class="col-sm-6">
                    <h1 class="m-0">My Prescriptions</h1>
                </div>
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
                            <tr>
                                <th>Patient</th>
                                <th>Date</th>
                                <th>Diagnosis</th>
                                <th>Medications</th>
                                <th>File</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prescriptions as $pres): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pres['patient_name']); ?></td>
                                <td><?php echo $pres['appt_date']; ?></td>
                                <td><?php echo htmlspecialchars(substr($pres['diagnosis'], 0, 40)) . (strlen($pres['diagnosis']) > 40 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars(substr($pres['medications'], 0, 40)) . (strlen($pres['medications']) > 40 ? '...' : ''); ?></td>
                                <td>
                                    <?php if ($pres['file_path']): ?>
                                        <span class="badge badge-success">Uploaded</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">No file</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($pres['file_path']): ?>
                                        <a href="index.php?page=prescriptions&action=download&id=<?php echo $pres['appointment_id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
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