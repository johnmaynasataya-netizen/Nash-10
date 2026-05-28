<?php
$pageTitle = 'Vessels - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$vessels = $pdo->query("SELECT * FROM vessels ORDER BY vessel_id DESC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item active">Vessels</li></ol></nav>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-ship me-2 text-primary"></i>Vessels</h3>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add New Vessel</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2"></i>All Vessels</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>ID</th><th>Vessel Name</th><th>Type</th><th>Capacity</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($vessels as $v): ?>
                    <tr>
                        <td><?php echo $v['vessel_id']; ?></td>
                        <td><?php echo htmlspecialchars($v['vessel_name']); ?></td>
                        <td><?php echo $v['vessel_type']; ?></td>
                        <td><span class="badge bg-primary"><?php echo $v['capacity']; ?></span></td>
                        <td><span class="badge bg-<?php echo $v['status']=='Active'?'success':($v['status']=='Maintenance'?'warning':'secondary'); ?>"><?php echo $v['status']; ?></span></td>
                        <td>
                            <a href="read.php?id=<?php echo $v['vessel_id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="update.php?id=<?php echo $v['vessel_id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete('delete.php?id=<?php echo $v['vessel_id']; ?>', 'Vessel #<?php echo $v['vessel_id']; ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>