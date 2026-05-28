<?php
$pageTitle = 'Add Vessel - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO vessels (vessel_name, capacity, vessel_type, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['vessel_name'], $_POST['capacity'], $_POST['vessel_type'], $_POST['status']]);
        header("Location: index.php?msg=".urlencode("Vessel added successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Vessels</a></li><li class="breadcrumb-item active">Add New</li></ol></nav>
<h3 class="mb-4"><i class="fas fa-plus-circle me-2 text-primary"></i>Add New Vessel</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Vessel Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label">Vessel Name</label><input type="text" name="vessel_name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" required min="1"></div>
            <div class="col-md-6"><label class="form-label">Vessel Type</label><input type="text" name="vessel_type" class="form-control" value="Passenger RORO" required></div>
            <div class="col-md-6"><label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Active">Active</option><option value="Maintenance">Maintenance</option><option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Vessel</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>