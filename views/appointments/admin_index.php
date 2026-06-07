<?php
$pageTitle = 'All Appointments';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Appointments</h1>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card">
                <div class="card-header">
                    <form method="GET" class="row">
                        <input type="hidden" name="page" value="appointments">
                        <div class="col-md-3"><input type="text" name="doctor_id" class="form-control" placeholder="Doctor ID" value="<?php echo htmlspecialchars($_GET['doctor_id'] ?? ''); ?>"></div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo ($_GET['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo ($_GET['status'] ?? '') == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo ($_GET['status'] ?? '') == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2"><input type="date" name="start_date" class="form-control" placeholder="Start Date" value="<?php echo htmlspecialchars($_GET['start_date'] ?? ''); ?>"></div>
                        <div class="col-md-2"><input type="date" name="end_date" class="form-control" placeholder="End Date" value="<?php echo htmlspecialchars($_GET['end_date'] ?? ''); ?>"></div>
                        <div class="col-md-3"><button type="submit" class="btn btn-primary">Filter</button> <a href="index.php?page=appointments" class="btn btn-default">Reset</a></div>
                    </form>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <thead><tr><th>Patient</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Reason</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($appointments as $apt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['specialization_name']); ?></td>
                                <td><?php echo $apt['appt_date']; ?></td>
                                <td><?php echo $apt['appt_time']; ?></td>
                                <td><span class="badge badge-<?php echo $apt['status'] == 'pending' ? 'warning' : ($apt['status'] == 'confirmed' ? 'info' : ($apt['status'] == 'completed' ? 'success' : 'danger')); ?>"><?php echo $apt['status']; ?></span></td>
                                <td><?php echo htmlspecialchars($apt['reason'] ?? '-'); ?></td>
                                <td>
                                    <form method="POST" action="index.php?page=appointments&action=updateStatus" style="display:inline">
                                        <?php echo CSRF::getTokenField(); ?>
                                        <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                        <select name="status" class="form-control form-control-sm" style="width:100px">
                                            <option value="pending" <?php echo $apt['status']=='pending'?'selected':''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $apt['status']=='confirmed'?'selected':''; ?>>Confirmed</option>
                                            <option value="completed" <?php echo $apt['status']=='completed'?'selected':''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $apt['status']=='cancelled'?'selected':''; ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <?php if ($paginator->hasPrev()): ?><a href="?page=appointments&p=<?php echo $paginator->prevPage(); ?>&<?php echo http_build_query($_GET); ?>" class="btn btn-default">Previous</a><?php endif; ?>
                    <span class="mx-2">Page <?php echo $paginator->currentPage(); ?> of <?php echo $paginator->totalPages(); ?></span>
                    <?php if ($paginator->hasNext()): ?><a href="?page=appointments&p=<?php echo $paginator->nextPage(); ?>&<?php echo http_build_query($_GET); ?>" class="btn btn-default">Next</a><?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>