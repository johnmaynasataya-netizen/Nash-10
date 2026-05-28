<?php
$pageTitle = 'View Ticket Detail - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT td.*, b.booking_id, b.booking_date, b.status AS booking_status, p.first_name, p.last_name, a.accommodation_type, a.description
    FROM ticket_details td
    JOIN bookings b ON td.booking_id = b.booking_id
    JOIN passengers p ON b.passenger_id = p.passenger_id
    JOIN accommodations a ON td.accommodation_id = a.accommodation_id
    WHERE td.ticket_detail_id = ?");
$stmt->execute([$id]); $t = $stmt->fetch();
if (!$t) { echo '<div class="alert alert-danger">Ticket detail not found.</div>'; require_once '../includes/footer.php'; exit; }
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Ticket Details</a></li><li class="breadcrumb-item active">View #<?php echo $t['ticket_detail_id']; ?></li></ol></nav>
<div class="row justify-content-center"><div class="col-md-6">
<div class="card">
    <div class="card-header d-flex justify-content-between"><span><i class="fas fa-receipt me-2"></i>Ticket Detail</span><span class="badge bg-primary">ID: <?php echo $t['ticket_detail_id']; ?></span></div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><td width="150" class="fw-bold">Booking:</td><td>#<?php echo $t['booking_id']; ?></td></tr>
            <tr><td class="fw-bold">Passenger:</td><td><?php echo htmlspecialchars($t['first_name'].' '.$t['last_name']); ?></td></tr>
            <tr><td class="fw-bold">Accommodation:</td><td><span class="badge bg-primary"><?php echo htmlspecialchars($t['accommodation_type']); ?></span></td></tr>
            <tr><td class="fw-bold">Description:</td><td><?php echo htmlspecialchars($t['description']); ?></td></tr>
            <tr><td class="fw-bold">Passengers:</td><td><?php echo $t['passenger_count']; ?></td></tr>
            <tr><td class="fw-bold">Unit Price:</td><td>₱<?php echo number_format($t['unit_price'],2); ?></td></tr>
            <tr><td class="fw-bold">Subtotal:</td><td class="text-success fw-bold fs-5">₱<?php echo number_format($t['subtotal'],2); ?></td></tr>
        </table>
        <div class="mt-3">
            <a href="update.php?id=<?php echo $t['ticket_detail_id']; ?>" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
</div></div>
<?php require_once '../includes/footer.php'; ?>