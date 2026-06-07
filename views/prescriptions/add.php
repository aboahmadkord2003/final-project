<?php
$pageTitle = 'Add Prescription';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Add Prescription</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=appointments" class="btn btn-default">Back to Appointments</a>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Prescription for Appointment #<?php echo $appointmentId; ?></h3>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <?php echo CSRF::getTokenField(); ?>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Diagnosis <span class="text-danger">*</span></label>
                            <textarea name="diagnosis" class="form-control" rows="3" placeholder="Enter diagnosis details" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Medications <span class="text-danger">*</span></label>
                            <textarea name="medications" class="form-control" rows="3" placeholder="List medications with dosage (e.g., Paracetamol 500mg - twice daily)" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Additional Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any additional instructions for the patient"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Upload Prescription (PDF, max 3MB)</label>
                            <input type="file" name="prescription_file" class="form-control-file" accept=".pdf">
                            <small class="text-muted">Optional. You can upload a scanned PDF of the prescription.</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Save Prescription</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>