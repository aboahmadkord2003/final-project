<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$role = Auth::role();
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php?page=dashboard" class="brand-link">
        <span class="brand-text font-weight-light">ClinicDesk</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="index.php?page=dashboard" class="nav-link <?php echo $currentPage == 'dashboard' ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="index.php?page=users&action=editProfile" class="nav-link">
                        <i class="nav-icon fas fa-user-edit"></i>
                        <p>Edit Profile</p>
                    </a>
                </li>

                <?php if ($role == 'admin'): ?>
                    <li class="nav-header">MANAGEMENT</li>
                    <li class="nav-item">
                        <a href="index.php?page=users" class="nav-link <?php echo $currentPage == 'users' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Users</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=doctors" class="nav-link <?php echo $currentPage == 'doctors' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>Doctors</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=specializations" class="nav-link <?php echo $currentPage == 'specializations' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-stethoscope"></i>
                            <p>Specializations</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=reports&action=appointments" class="nav-link <?php echo $currentPage == 'reports' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Reports</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a href="index.php?page=appointments" class="nav-link <?php echo $currentPage == 'appointments' ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Appointments</p>
                    </a>
                </li>

                <?php if ($role == 'patient'): ?>
                    <li class="nav-item">
                        <a href="index.php?page=prescriptions" class="nav-link <?php echo $currentPage == 'prescriptions' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-file-prescription"></i>
                            <p>My Prescriptions</p>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>