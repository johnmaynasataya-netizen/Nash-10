<?php
$pageTitle = 'Accommodations - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$accommodations = $pdo->query("SELECT * FROM accommodations ORDER BY price ASC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item active">Accommodations</li></ol></nav>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-bed me-2 text-primary"></i>Accommodations</h3>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add New</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2"></i>All Accommodations</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>ID</th><th>Type</th><th>Price</th><th>Capacity</th><th>Description</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($accommodations as $a): ?>
                    <tr>
                        <td><?php echo $a['accommodation_id']; ?></td>
                        <td><span class="badge bg-primary"><?php echo htmlspecialchars($a['accommodation_type']); ?></span></td>
                        <td class="fw-bold text-success">₱<?php echo number_format($a['price'],2); ?></td>
                        <td><?php echo $a['capacity_per_room']; ?></td>
                        <td><?php echo htmlspecialchars(substr($a['description'],0,50)).(strlen($a['description'])>50?'...':''); ?></td>
                        <td>
                            <a href="read.php?id=<?php echo $a['accommodation_id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="update.php?id=<?php echo $a['accommodation_id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete('delete.php?id=<?php echo $a['accommodation_id']; ?>', 'Accommodation #<?php echo $a['accommodation_id']; ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>