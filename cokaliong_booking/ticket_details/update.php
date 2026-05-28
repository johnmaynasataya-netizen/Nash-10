<?php
$pageTitle = 'Edit Ticket Detail - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE ticket_details SET booking_id=?, accommodation_id=?, passenger_count=?, unit_price=?, subtotal=? WHERE ticket_detail_id=?");
        $subtotal = $_POST['unit_price'] * $_POST['passenger_count'];
        $stmt->execute([$_POST['booking_id'], $_POST['accommodation_id'], $_POST['passenger_count'], $_POST['unit_price'], $subtotal, $id]);
        header("Location: index.php?msg=".urlencode("Ticket detail updated successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$stmt = $pdo->prepare("SELECT * FROM ticket_details WHERE ticket_detail_id = ?");
$stmt->execute([$id]); $t = $stmt->fetch();
if (!$t) { echo '<div class="alert alert-danger">Not found.</div>'; require_once '../includes/footer.php'; exit; }
$bookings = $pdo->query("SELECT b.booking_id, p.first_name, p.last_name FROM bookings b JOIN passengers p ON b.passenger_id = p.passenger_id ORDER BY b.booking_id DESC")->fetchAll();
$accommodations = $pdo->query("SELECT * FROM accommodations ORDER BY price ASC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Ticket Details</a></li><li class="breadcrumb-item active">Edit #<?php echo $t['ticket_detail_id']; ?></li></ol></nav>
<h3 class="mb-4"><i class="fas fa-edit me-2 text-primary"></i>Edit Ticket Detail</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Ticket Detail Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label">Booking</label>
                <select name="booking_id" class="form-select select2" required>
                    <?php foreach ($bookings as $b): ?>
                    <option value="<?php echo $b['booking_id']; ?>" <?php echo $t['booking_id']==$b['booking_id']?'selected':''; ?>>#<?php echo $b['booking_id']; ?> - <?php echo htmlspecialchars($b['first_name'].' '.$b['last_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">Accommodation</label>
                <select name="accommodation_id" id="accommodation_id" class="form-select select2" required>
                    <?php foreach ($accommodations as $a): ?>
                    <option value="<?php echo $a['accommodation_id']; ?>" data-price="<?php echo $a['price']; ?>" <?php echo $t['accommodation_id']==$a['accommodation_id']?'selected':''; ?>><?php echo htmlspecialchars($a['accommodation_type'].' - ₱'.number_format($a['price'],2)); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Passenger Count</label><input type="number" name="passenger_count" id="passenger_count" class="form-control" value="<?php echo $t['passenger_count']; ?>" min="1" required></div>
            <div class="col-md-4"><label class="form-label">Unit Price (₱)</label><input type="number" step="0.01" name="unit_price" id="unit_price" class="form-control" value="<?php echo $t['unit_price']; ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Subtotal (₱)</label><input type="number" step="0.01" name="subtotal" id="subtotal" class="form-control" value="<?php echo $t['subtotal']; ?>" readonly></div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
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
        $('#subtotal').val((price * count).toFixed(2));
    }
    $('#accommodation_id, #passenger_count').on('change input', calc);
});
</script>
<?php require_once '../includes/footer.php'; ?>