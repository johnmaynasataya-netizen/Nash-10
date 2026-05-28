<?php
$pageTitle = 'View Passenger - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';

$id = $_GET['id'] ?? 0;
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
        <li class="breadcrumb-item active">View #<?php echo $p['passenger_id']; ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-user me-2"></i>Passenger Details</span>
                <span class="badge bg-primary">ID: <?php echo $p['passenger_id']; ?></span>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><td width="150" class="fw-bold">Name:</td><td><?php echo htmlspecialchars($p['first_name'].' '.$p['last_name']); ?></td></tr>
                    <tr><td class="fw-bold">Contact:</td><td><?php echo $p['contact_number']; ?></td></tr>
                    <tr><td class="fw-bold">Email:</td><td><?php echo htmlspecialchars($p['email']); ?></td></tr>
                    <tr><td class="fw-bold">Address:</td><td><?php echo htmlspecialchars($p['address']); ?></td></tr>
                    <tr><td class="fw-bold">City:</td><td><span class="badge bg-info"><?php echo htmlspecialchars($p['city']); ?></span></td></tr>
                    <tr><td class="fw-bold">Province:</td><td><?php echo htmlspecialchars($p['province']); ?></td></tr>
                    <tr><td class="fw-bold">Registered:</td><td><?php echo date('F d, Y', strtotime($p['date_registered'])); ?></td></tr>
                </table>
                <div class="mt-3">
                    <a href="update.php?id=<?php echo $p['passenger_id']; ?>" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
                    <a href="index.php" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>