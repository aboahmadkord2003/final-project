<?php
$pageTitle = 'Patient Dashboard';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Patient Dashboard</h1>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <?php if ($nextAppointment): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card bg-info text-white">
                        <div class="card-header"><h3 class="card-title">Next Appointment</h3></div>
                        <div class="card-body">
                            <strong>Doctor:</strong> <?php echo htmlspecialchars($nextAppointment['doctor_name']); ?><br>
                            <strong>Date:</strong> <?php echo $nextAppointment['appt_date']; ?> at <?php echo $nextAppointment['appt_time']; ?><br>
                            <strong>Status:</strong> <?php echo ucfirst($nextAppointment['status']); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="small-box bg-primary">
                        <div class="inner"><h3><?php echo count($prescriptions); ?></h3><p>Prescriptions Available</p></div>
                        <div class="icon"><i class="fas fa-file-prescription"></i></div>
                        <a href="index.php?page=prescriptions" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="small-box bg-success">
                        <div class="inner"><h3><a href="index.php?page=appointments&action=book" class="text-white">Book Now</a></h3><p>New Appointment</p></div>
                        <div class="icon"><i class="fas fa-calendar-plus"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>