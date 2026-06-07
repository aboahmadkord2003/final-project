<?php
$pageTitle = 'Edit Profile';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Profile</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php?page=dashboard" class="btn btn-default">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Personal Information</h3>
                        </div>
                        <form method="POST">
                            <?php echo CSRF::getTokenField(); ?>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label>New Password (leave blank to keep current)</label>
                                    <input type="password" name="new_password" class="form-control" 
                                           placeholder="Min 6 characters">
                                </div>
                                
                                <?php if ($role == 'doctor' && $doctorData): ?>
                                    <hr>
                                    <h4>Doctor Information</h4>
                                    <div class="form-group">
                                        <label>Specialization</label>
                                        <input type="text" class="form-control" 
                                               value="<?php echo htmlspecialchars($doctorData['specialization_name'] ?? ''); ?>" disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>Bio</label>
                                        <textarea name="bio" class="form-control" rows="3"><?php 
                                            echo htmlspecialchars($doctorData['bio'] ?? ''); 
                                        ?></textarea>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Profile Info</h3>
                        </div>
                        <div class="card-body text-center">
                            <i class="fas fa-user-circle fa-5x text-muted mb-3"></i>
                            <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                            <p><strong>Role:</strong> <?php echo ucfirst($role); ?></p>
                            <p><strong>Member since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>