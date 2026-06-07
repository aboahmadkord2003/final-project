<?php
$pageTitle = 'Login - ClinicDesk';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- Font Awesome (local) -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    
    <!-- AdminLTE CSS (local) -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/assets/adminlte/css/adminlte.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1>ClinicDesk</h1>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Sign in to access dashboard</p>
            
            <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-<?php echo $_SESSION['flash']['type']; ?>">
                <?php echo htmlspecialchars($_SESSION['flash']['message']); ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
            
            <form action="index.php?page=login&action=authenticate" method="POST">
                <?php echo CSRF::getTokenField(); ?>
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery (local) -->
<script src="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap JS (local) -->
<script src="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE JS (local) -->
<script src="<?php echo APP_URL; ?>/public/assets/adminlte/js/adminlte.min.js"></script>
</body>
</html>