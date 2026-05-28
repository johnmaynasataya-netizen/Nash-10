<?php
$pageTitle = 'Bookings - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$bookings = $pdo->query("SELECT b.*, p.first_name, p.last_name, v.vessel_name, s.departure_date, s.route_from, s.route_to 
    FROM bookings b 
    JOIN passengers p ON b.passenger_id = p.passenger_id 
    JOIN schedules s ON b.schedule_id = s.schedule_id 
    JOIN vessels v ON s.vessel_id = v.vessel_id 
    ORDER BY b.booking_date DESC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item active">Bookings</li></ol></nav>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-ticket-alt me-2 text-primary"></i>Bookings</h3>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>New Booking</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2"></i>All Bookings</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>ID</th><th>Passenger</th><th>Vessel</th><th>Route</th><th>Date</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td>#<?php echo $b['booking_id']; ?></td>
                        <td><?php echo htmlspecialchars($b['first_name'].' '.$b['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['vessel_name']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo $b['route_from']; ?> → <?php echo $b['route_to']; ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                        <td class="fw-bold text-success">₱<?php echo number_format($b['total_amount'],2); ?></td>
                        <td><span class="badge bg-<?php echo $b['status']=='Confirmed'?'success':($b['status']=='Pending'?'warning':($b['status']=='Cancelled'?'danger':'info')); ?>"><?php echo $b['status']; ?></span></td>
                        <td>
                            <a href="read.php?id=<?php echo $b['booking_id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="update.php?id=<?php echo $b['booking_id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete('delete.php?id=<?php echo $b['booking_id']; ?>', 'Booking #<?php echo $b['booking_id']; ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>