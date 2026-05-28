<?php
$pageTitle = 'Edit Vessel - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE vessels SET vessel_name=?, capacity=?, vessel_type=?, status=? WHERE vessel_id=?");
        $stmt->execute([$_POST['vessel_name'], $_POST['capacity'], $_POST['vessel_type'], $_POST['status'], $id]);
        header("Location: index.php?msg=".urlencode("Vessel updated successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$stmt = $pdo->prepare("SELECT * FROM vessels WHERE vessel_id = ?");
$stmt->execute([$id]); $v = $stmt->fetch();
if (!$v) { echo '<div class="alert alert-danger">Vessel not found.</div>'; require_once '../includes/footer.php'; exit; }
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Vessels</a></li><li class="breadcrumb-item active">Edit #<?php echo $v['vessel_id']; ?></li></ol></nav>
<h3 class="mb-4"><i class="fas fa-edit me-2 text-primary"></i>Edit Vessel</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Vessel Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label">Vessel Name</label><input type="text" name="vessel_name" class="form-control" value="<?php echo htmlspecialchars($v['vessel_name']); ?>" required></div>
            <div class="col-md-6"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" value="<?php echo $v['capacity']; ?>" required min="1"></div>
            <div class="col-md-6"><label class="form-label">Vessel Type</label><input type="text" name="vessel_type" class="form-control" value="<?php echo htmlspecialchars($v['vessel_type']); ?>" required></div>
            <div class="col-md-6"><label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Active" <?php echo $v['status']=='Active'?'selected':''; ?>>Active</option>
                    <option value="Maintenance" <?php echo $v['status']=='Maintenance'?'selected':''; ?>>Maintenance</option>
                    <option value="Inactive" <?php echo $v['status']=='Inactive'?'selected':''; ?>>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Vessel</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>