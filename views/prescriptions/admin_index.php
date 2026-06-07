<?php
$pageTitle = 'All Prescriptions';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Prescriptions</h1>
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
                                <th>Doctor</th>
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
                                <td><?php echo htmlspecialchars($pres['doctor_name']); ?></td>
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
                            <?php if (empty($prescriptions)): ?>
                                <tr><td colspan="7" class="text-center">No prescriptions found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <?php if ($paginator->hasPrev()): ?>
                        <a href="?page=prescriptions&p=<?php echo $paginator->prevPage(); ?>" class="btn btn-default">Previous</a>
                    <?php endif; ?>
                    <span class="mx-2">Page <?php echo $paginator->currentPage(); ?> of <?php echo $paginator->totalPages(); ?></span>
                    <?php if ($paginator->hasNext()): ?>
                        <a href="?page=prescriptions&p=<?php echo $paginator->nextPage(); ?>" class="btn btn-default">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>