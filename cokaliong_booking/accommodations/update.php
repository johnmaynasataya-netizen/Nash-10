<?php
$pageTitle = 'Edit Accommodation - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE accommodations SET accommodation_type=?, price=?, description=?, capacity_per_room=? WHERE accommodation_id=?");
        $stmt->execute([$_POST['accommodation_type'], $_POST['price'], $_POST['description'], $_POST['capacity_per_room'], $id]);
        header("Location: index.php?msg=".urlencode("Accommodation updated successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$stmt = $pdo->prepare("SELECT * FROM accommodations WHERE accommodation_id = ?");
$stmt->execute([$id]); $a = $stmt->fetch();
if (!$a) { echo '<div class="alert alert-danger">Not found.</div>'; require_once '../includes/footer.php'; exit; }
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Accommodations</a></li><li class="breadcrumb-item active">Edit #<?php echo $a['accommodation_id']; ?></li></ol></nav>
<h3 class="mb-4"><i class="fas fa-edit me-2 text-primary"></i>Edit Accommodation</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Accommodation Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label">Type</label><input type="text" name="accommodation_type" class="form-control" value="<?php echo htmlspecialchars($a['accommodation_type']); ?>" required></div>
            <div class="col-md-6"><label class="form-label">Price (₱)</label><input type="number" step="0.01" name="price" class="form-control" value="<?php echo $a['price']; ?>" required min="0"></div>
            <div class="col-md-6"><label class="form-label">Capacity per Room</label><input type="number" name="capacity_per_room" class="form-control" value="<?php echo $a['capacity_per_room']; ?>" required min="1"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($a['description']); ?></textarea></div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>