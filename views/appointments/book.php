<?php
$pageTitle = 'Book Appointment';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1 class="m-0">Book Appointment</h1></div>
                <div class="col-sm-6 text-right"><a href="index.php?page=appointments" class="btn btn-default">Back</a></div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Appointment Details</h3></div>
                <form method="POST">
                    <?php echo CSRF::getTokenField(); ?>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Select Doctor</label>
                            <select name="doctor_id" id="doctor_id" class="form-control" required>
                                <option value="">-- Select Doctor --</option>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?php echo $doc['id']; ?>" data-days="<?php echo $doc['available_days']; ?>">
                                        Dr. <?php echo htmlspecialchars($doc['doctor_name']); ?> - <?php echo htmlspecialchars($doc['specialization_name']); ?> ($<?php echo $doc['consultation_fee']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Available Days</label>
                            <div id="availableDays" class="text-muted">Select a doctor to see available days</div>
                        </div>
                        <div class="form-group">
                            <label>Appointment Date</label>
                            <input type="date" name="appt_date" id="appt_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Time Slot</label>
                            <select name="appt_time" class="form-control" required>
                                <option value="">-- Select Time --</option>
                                <option value="09:00:00">09:00 AM</option><option value="09:30:00">09:30 AM</option>
                                <option value="10:00:00">10:00 AM</option><option value="10:30:00">10:30 AM</option>
                                <option value="11:00:00">11:00 AM</option><option value="11:30:00">11:30 AM</option>
                                <option value="12:00:00">12:00 PM</option><option value="12:30:00">12:30 PM</option>
                                <option value="14:00:00">02:00 PM</option><option value="14:30:00">02:30 PM</option>
                                <option value="15:00:00">03:00 PM</option><option value="15:30:00">03:30 PM</option>
                                <option value="16:00:00">04:00 PM</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Reason for Visit</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="Briefly describe your symptoms or reason for visit"></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Book Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('doctor_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const days = selected.getAttribute('data-days');
    document.getElementById('availableDays').innerHTML = days ? 'Available: ' + days : 'Select a doctor';
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>