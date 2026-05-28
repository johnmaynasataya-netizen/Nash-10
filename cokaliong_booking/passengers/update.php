<?php
$pageTitle = 'Edit Passenger - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';

$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE passengers SET first_name=?, last_name=?, contact_number=?, email=?, address=?, city=?, province=?, date_registered=? WHERE passenger_id=?");
        $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['contact_number'], $_POST['email'], $_POST['address'], $_POST['city'], $_POST['province'], $_POST['date_registered'], $id]);
        header("Location: index.php?msg=".urlencode("Passenger updated successfully!")."&type=success");
        exit;
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$stmt = $pdo->prepare("SELECT * FROM passengers WHERE passenger_id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) {
    echo '<div class="alert alert-danger">Passenger not found.</div>';
    require_once '../includes/footer.php';
    exit;
}
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Passengers</a></li>
        <li class="breadcrumb-item active">Edit #<?php echo $p['passenger_id']; ?></li>
    </ol>
</nav>

<h3 class="mb-4"><i class="fas fa-user-edit me-2 text-primary"></i>Edit Passenger</h3>

<?php if (isset($error)): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Passenger Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($p['first_name']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($p['last_name']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="<?php echo $p['contact_number']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($p['email']); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($p['address']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($p['city']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Province</label>
                <input type="text" name="province" class="form-control" value="<?php echo htmlspecialchars($p['province']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Date Registered</label>
                <input type="date" name="date_registered" class="form-control" value="<?php echo $p['date_registered']; ?>" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Passenger</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>