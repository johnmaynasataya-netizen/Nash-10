<?php
$pageTitle = 'Edit Booking - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE bookings SET passenger_id=?, schedule_id=?, payment_method=?, total_amount=?, status=? WHERE booking_id=?");
        $stmt->execute([$_POST['passenger_id'], $_POST['schedule_id'], $_POST['payment_method'], $_POST['total_amount'], $_POST['status'], $id]);
        $stmt2 = $pdo->prepare("UPDATE ticket_details SET accommodation_id=?, passenger_count=?, unit_price=?, subtotal=? WHERE booking_id=?");
        $stmt2->execute([$_POST['accommodation_id'], $_POST['passenger_count'], $_POST['unit_price'], $_POST['subtotal'], $id]);
        $pdo->commit();
        header("Location: index.php?msg=".urlencode("Booking updated successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $pdo->rollBack(); $error = "Error: " . $e->getMessage(); }
}
$stmt = $pdo->prepare("SELECT b.*, td.accommodation_id, td.passenger_count, td.unit_price, td.subtotal FROM bookings b JOIN ticket_details td ON b.booking_id = td.booking_id WHERE b.booking_id = ?");
$stmt->execute([$id]); $b = $stmt->fetch();
if (!$b) { echo '<div class="alert alert-danger">Booking not found.</div>'; require_once '../includes/footer.php'; exit; }
$passengers = $pdo->query("SELECT passenger_id, first_name, last_name FROM passengers ORDER BY last_name, first_name")->fetchAll();
$schedules = $pdo->query("SELECT s.schedule_id, v.vessel_name, s.departure_date, s.departure_time, s.route_from, s.route_to FROM schedules s JOIN vessels v ON s.vessel_id = v.vessel_id ORDER BY s.departure_date")->fetchAll();
$accommodations = $pdo->query("SELECT * FROM accommodations ORDER BY price ASC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Bookings</a></li><li class="breadcrumb-item active">Edit #<?php echo $b['booking_id']; ?></li></ol></nav>
<h3 class="mb-4"><i class="fas fa-edit me-2 text-primary"></i>Edit Booking</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Booking Details</div>
    <div class="card-body">
        <form method="POST" class="row g-3" id="bookingForm">
            <div class="col-md-6"><label class="form-label">Passenger</label>
                <select name="passenger_id" class="form-select select2" required>
                    <?php foreach ($passengers as $p): ?>
                    <option value="<?php echo $p['passenger_id']; ?>" <?php echo $b['passenger_id']==$p['passenger_id']?'selected':''; ?>><?php echo htmlspecialchars($p['last_name'].', '.$p['first_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">Schedule</label>
                <select name="schedule_id" class="form-select select2" required>
                    <?php foreach ($schedules as $s): ?>
                    <option value="<?php echo $s['schedule_id']; ?>" <?php echo $b['schedule_id']==$s['schedule_id']?'selected':''; ?>><?php echo htmlspecialchars($s['vessel_name'].' | '.date('M d',strtotime($s['departure_date'])).' '.$s['route_from'].'→'.$s['route_to']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Accommodation</label>
                <select name="accommodation_id" id="accommodation_id" class="form-select select2" required>
                    <?php foreach ($accommodations as $a): ?>
                    <option value="<?php echo $a['accommodation_id']; ?>" data-price="<?php echo $a['price']; ?>" <?php echo $b['accommodation_id']==$a['accommodation_id']?'selected':''; ?>><?php echo htmlspecialchars($a['accommodation_type'].' - ₱'.number_format($a['price'],2)); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Passenger Count</label><input type="number" name="passenger_count" id="passenger_count" class="form-control" value="<?php echo $b['passenger_count']; ?>" min="1" required></div>
            <div class="col-md-4"><label class="form-label">Unit Price (₱)</label><input type="number" step="0.01" name="unit_price" id="unit_price" class="form-control" value="<?php echo $b['unit_price']; ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Subtotal (₱)</label><input type="number" step="0.01" name="subtotal" id="subtotal" class="form-control" value="<?php echo $b['subtotal']; ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Total Amount (₱)</label><input type="number" step="0.01" name="total_amount" id="total_amount" class="form-control" value="<?php echo $b['total_amount']; ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="GCash" <?php echo $b['payment_method']=='GCash'?'selected':''; ?>>GCash</option>
                    <option value="Maya" <?php echo $b['payment_method']=='Maya'?'selected':''; ?>>Maya</option>
                    <option value="Cash" <?php echo $b['payment_method']=='Cash'?'selected':''; ?>>Cash</option>
                    <option value="Credit Card" <?php echo $b['payment_method']=='Credit Card'?'selected':''; ?>>Credit Card</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Pending" <?php echo $b['status']=='Pending'?'selected':''; ?>>Pending</option>
                    <option value="Confirmed" <?php echo $b['status']=='Confirmed'?'selected':''; ?>>Confirmed</option>
                    <option value="Cancelled" <?php echo $b['status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                    <option value="Completed" <?php echo $b['status']=='Completed'?'selected':''; ?>>Completed</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Booking</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
$(document).ready(function(){
    function calc(){
        var price = parseFloat($('#accommodation_id option:selected').data('price')) || 0;
        var count = parseInt($('#passenger_count').val()) || 1;
        $('#unit_price').val(price.toFixed(2));
        var sub = price * count;
        $('#subtotal').val(sub.toFixed(2));
        $('#total_amount').val(sub.toFixed(2));
    }
    $('#accommodation_id, #passenger_count').on('change input', calc);
});
</script>
<?php require_once '../includes/footer.php'; ?>