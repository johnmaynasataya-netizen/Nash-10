<?php
$pageTitle = 'Ticket Details - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$tickets = $pdo->query("SELECT td.*, b.booking_id, p.first_name, p.last_name, a.accommodation_type, a.price
    FROM ticket_details td
    JOIN bookings b ON td.booking_id = b.booking_id
    JOIN passengers p ON b.passenger_id = p.passenger_id
    JOIN accommodations a ON td.accommodation_id = a.accommodation_id
    ORDER BY td.ticket_detail_id DESC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item active">Ticket Details</li></ol></nav>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-receipt me-2 text-primary"></i>Ticket Details</h3>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add Ticket Detail</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2"></i>All Ticket Details</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>ID</th><th>Booking</th><th>Passenger</th><th>Accommodation</th><th>Count</th><th>Unit Price</th><th>Subtotal</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td><?php echo $t['ticket_detail_id']; ?></td>
                        <td>#<?php echo $t['booking_id']; ?></td>
                        <td><?php echo htmlspecialchars($t['first_name'].' '.$t['last_name']); ?></td>
                        <td><span class="badge bg-primary"><?php echo htmlspecialchars($t['accommodation_type']); ?></span></td>
                        <td><?php echo $t['passenger_count']; ?></td>
                        <td>₱<?php echo number_format($t['unit_price'],2); ?></td>
                        <td class="fw-bold text-success">₱<?php echo number_format($t['subtotal'],2); ?></td>
                        <td>
                            <a href="read.php?id=<?php echo $t['ticket_detail_id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="update.php?id=<?php echo $t['ticket_detail_id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete('delete.php?id=<?php echo $t['ticket_detail_id']; ?>', 'Ticket #<?php echo $t['ticket_detail_id']; ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>