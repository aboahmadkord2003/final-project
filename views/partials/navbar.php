<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="index.php?page=dashboard" class="nav-link">Home</a>
        </li>
    </ul>
    
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user-circle"></i> 
                <?php echo htmlspecialchars(Auth::currentUser()['name'] ?? ''); ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <span class="dropdown-item text-muted">
                    <i class="fas fa-tag"></i> Role: <?php echo ucfirst(Auth::role()); ?>
                </span>
                <div class="dropdown-divider"></div>
                <form method="POST" action="index.php?page=logout&action=logout" id="logout-form">
                    <?php echo CSRF::getTokenField(); ?>
                    <button type="submit" class="dropdown-item" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>