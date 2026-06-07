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
            
            <?php if (empty($prescriptions)): ?>
                <div class="alert alert-info">No prescriptions found. Prescriptions will appear here after your appointments are completed.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($prescriptions as $pres): ?>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="card-title mb-0">Prescription - Dr. <?php echo htmlspecialchars($pres['doctor_name']); ?></h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>Date:</strong> <?php echo $pres['appt_date']; ?></p>
                                    <p><strong>Diagnosis:</strong></p>
                                    <p><?php echo nl2br(htmlspecialchars($pres['diagnosis'])); ?></p>
                                    <p><strong>Medications:</strong></p>
                                    <p><?php echo nl2br(htmlspecialchars($pres['medications'])); ?></p>
                                    <?php if ($pres['notes']): ?>
                                        <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($pres['notes'])); ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($pres['file_path']): ?>
                                    <div class="card-footer">
                                        <a href="index.php?page=prescriptions&action=download&id=<?php echo $pres['appointment_id']; ?>" class="btn btn-primary">
                                            <i class="fas fa-file-pdf"></i> Download PDF
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>