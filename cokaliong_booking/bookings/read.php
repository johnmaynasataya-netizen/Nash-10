<?php
$pageTitle = 'View Booking - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT b.*, p.first_name, p.last_name, p.contact_number, p.email, p.address, p.city, p.province,
    v.vessel_name, s.departure_date, s.departure_time, s.arrival_date, s.arrival_time, s.route_from, s.route_to,
    a.accommodation_type, a.price, td.passenger_count, td.subtotal
    FROM bookings b
    JOIN passengers p ON b.passenger_id = p.passenger_id
    JOIN schedules s ON b.schedule_id = s.schedule_id
    JOIN vessels v ON s.vessel_id = v.vessel_id
    JOIN ticket_details td ON b.booking_id = td.booking_id
    JOIN accommodations a ON td.accommodation_id = a.accommodation_id
    WHERE b.booking_id = ?");
$stmt->execute([$id]); $b = $stmt->fetch();
if (!$b) { echo '<div class="alert alert-danger">Booking not found.</div>'; require_once '../includes/footer.php'; exit; }
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Bookings</a></li><li class="breadcrumb-item active">View #<?php echo $b['booking_id']; ?></li></ol></nav>
<div class="row justify-content-center"><div class="col-md-8">
<div class="card">
    <div class="card-header d-flex justify-content-between"><span><i class="fas fa-ticket-alt me-2"></i>Booking Details</span><span class="badge bg-primary">ID: <?php echo $b['booking_id']; ?></span></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="text-primary border-bottom pb-2">Passenger Info</h5>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($b['first_name'].' '.$b['last_name']); ?></p>
                <p><strong>Contact:</strong> <?php echo $b['contact_number']; ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($b['email']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($b['address'].', '.$b['city'].', '.$b['province']); ?></p>
            </div>
            <div class="col-md-6">
                <h5 class="text-primary border-bottom pb-2">Trip Info</h5>
                <p><strong>Vessel:</strong> <?php echo htmlspecialchars($b['vessel_name']); ?></p>
                <p><strong>Route:</strong> <span class="badge bg-secondary"><?php echo $b['route_from']; ?> → <?php echo $b['route_to']; ?></span></p>
                <p><strong>Departure:</strong> <?php echo date('M d, Y h:i A', strtotime($b['departure_date'].' '.$b['departure_time'])); ?></p>
                <p><strong>Arrival:</strong> <?php echo date('M d, Y h:i A', strtotime($b['arrival_date'].' '.$b['arrival_time'])); ?></p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <h5 class="text-primary border-bottom pb-2">Accommodation</h5>
                <p><strong>Type:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($b['accommodation_type']); ?></span></p>
                <p><strong>Passengers:</strong> <?php echo $b['passenger_count']; ?></p>
                <p><strong>Unit Price:</strong> ₱<?php echo number_format($b['price'],2); ?></p>
                <p><strong>Subtotal:</strong> ₱<?php echo number_format($b['subtotal'],2); ?></p>
            </div>
            <div class="col-md-6">
                <h5 class="text-primary border-bottom pb-2">Payment</h5>
                <p><strong>Method:</strong> <?php echo $b['payment_method']; ?></p>
                <p><strong>Total:</strong> <span class="fs-4 text-success fw-bold">₱<?php echo number_format($b['total_amount'],2); ?></span></p>
                <p><strong>Status:</strong> <span class="badge bg-<?php echo $b['status']=='Confirmed'?'success':($b['status']=='Pending'?'warning':'danger'); ?>"><?php echo $b['status']; ?></span></p>
                <p><strong>QR Code:</strong> <code><?php echo $b['qr_code']; ?></code></p>
            </div>
        </div>
        <div class="mt-3">
            <a href="update.php?id=<?php echo $b['booking_id']; ?>" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="index.php" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
</div></div>
<?php require_once '../includes/footer.php'; ?>