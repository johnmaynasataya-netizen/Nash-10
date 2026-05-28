<?php
$pageTitle = 'Passengers - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';

$stmt = $pdo->query("SELECT * FROM passengers ORDER BY passenger_id DESC");
$passengers = $stmt->fetchAll();
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Passengers</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-users me-2 text-primary"></i>Passengers</h3>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add New Passenger</a>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-list me-2"></i>All Passengers</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Contact</th><th>Email</th><th>City</th><th>Registered</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($passengers as $p): ?>
                    <tr>
                        <td><?php echo $p['passenger_id']; ?></td>
                        <td><?php echo htmlspecialchars($p['first_name'].' '.$p['last_name']); ?></td>
                        <td><?php echo $p['contact_number']; ?></td>
                        <td><?php echo htmlspecialchars($p['email']); ?></td>
                        <td><span class="badge bg-info"><?php echo htmlspecialchars($p['city']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($p['date_registered'])); ?></td>
                        <td>
                            <a href="read.php?id=<?php echo $p['passenger_id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="update.php?id=<?php echo $p['passenger_id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete('delete.php?id=<?php echo $p['passenger_id']; ?>', 'Passenger #<?php echo $p['passenger_id']; ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>