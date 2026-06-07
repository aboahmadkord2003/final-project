<?php
$pageTitle = 'Manage Doctors';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/sidebar.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manage Doctors</h1>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            
            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr><th>Doctor Name</th><th>Email</th><th>Specialization</th><th>Fee</th><th>Availability</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $doc): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($doc['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($doc['email']); ?></td>
                                <td><?php echo htmlspecialchars($doc['specialization_name']); ?></td>
                                <td>$<?php echo $doc['consultation_fee']; ?></td>
                                <td><?php echo $doc['available_days']; ?></td>
                                <td><span class="badge badge-<?php echo $doc['is_active'] ? 'success' : 'secondary'; ?>"><?php echo $doc['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                                <td><a href="index.php?page=doctors&action=edit&id=<?php echo $doc['user_id']; ?>" class="btn btn-sm btn-primary">Edit</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <?php if ($paginator->hasPrev()): ?><a href="?page=doctors&p=<?php echo $paginator->prevPage(); ?>" class="btn btn-default">Previous</a><?php endif; ?>
                    <span class="mx-2">Page <?php echo $paginator->currentPage(); ?> of <?php echo $paginator->totalPages(); ?></span>
                    <?php if ($paginator->hasNext()): ?><a href="?page=doctors&p=<?php echo $paginator->nextPage(); ?>" class="btn btn-default">Next</a><?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>