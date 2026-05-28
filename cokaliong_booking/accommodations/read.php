<?php
$pageTitle = 'View Accommodation - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM accommodations WHERE accommodation_id = ?");
$stmt->execute([$id]); $a = $stmt->fetch();
if (!$a) { echo '<div class="alert alert-danger">Not found.</div>'; require_once '../includes/footer.php'; exit; }
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Accommodations</a></li><li class="breadcrumb-item active">View #<?php echo $a['accommodation_id']; ?></li></ol></nav>
<div class="row justify-content-center"><div class="col-md-6">
<div class="card">
    <div class="card-header d-flex justify-content-between"><span><i class="fas fa-bed me-2"></i>Accommodation Details</span><span class="badge bg-primary">ID: <?php echo $a['accommodation_id']; ?></span></div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><td width="140" class="fw-bold">Type:</td><td><span class="badge bg-primary"><?php echo htmlspecialchars($a['accommodation_type']); ?></span></td></tr>
            <tr><td class="fw-bold">Price:</td><td class="text-success fw-bold fs-5">₱<?php echo number_format($a['price'],2); ?></td></tr>
            <tr><td class="fw-bold">Capacity:</td><td><?php echo $a['capacity_per_room']; ?> person(s)</td></tr>
            <tr><td class="fw-bold">Description:</td><td><?php echo nl2br(htmlspecialchars($a['description'])); ?></td></tr>
        </table>
        <div class="mt-3">
            <a href="update.php?id=<?php echo $a['accommodation_id']; ?>" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
</div></div>
<?php require_once '../includes/footer.php'; ?>