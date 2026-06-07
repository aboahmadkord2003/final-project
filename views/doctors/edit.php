<?php
$pageTitle = 'Edit Doctor';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Doctor: <?php echo htmlspecialchars($doctor['name']); ?></h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=doctors" class="btn btn-default">Back to Doctors</a>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Doctor Information</h3></div>
                <form method="POST">
                    <?php echo CSRF::getTokenField(); ?>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Specialization</label>
                            <select name="specialization_id" class="form-control">
                                <?php foreach ($specializations as $spec): ?>
                                    <option value="<?php echo $spec['id']; ?>" <?php echo ($spec['id'] == $doctor['specialization_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($spec['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Consultation Fee</label>
                            <input type="number" step="0.01" name="consultation_fee" class="form-control" value="<?php echo $doctor['consultation_fee']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Available Days</label>
                            <div class="row">
                                <?php $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']; ?>
                                <?php foreach ($days as $day): ?>
                                    <div class="col-md-2">
                                        <div class="checkbox">
                                            <label><input type="checkbox" name="available_days[]" value="<?php echo $day; ?>" <?php echo in_array($day, $currentDays) ? 'checked' : ''; ?>> <?php echo $day; ?></label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio" class="form-control" rows="4"><?php echo htmlspecialchars($doctor['bio'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>