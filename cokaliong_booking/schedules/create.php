<?php
$pageTitle = 'Add Schedule - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO schedules (vessel_id, route_from, route_to, departure_date, departure_time, arrival_date, arrival_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['vessel_id'], $_POST['route_from'], $_POST['route_to'], $_POST['departure_date'], $_POST['departure_time'], $_POST['arrival_date'], $_POST['arrival_time'], $_POST['status']]);
        header("Location: index.php?msg=".urlencode("Schedule added successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$vessels = $pdo->query("SELECT vessel_id, vessel_name FROM vessels WHERE status='Active' ORDER BY vessel_name")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Schedules</a></li><li class="breadcrumb-item active">Add New</li></ol></nav>
<h3 class="mb-4"><i class="fas fa-calendar-plus me-2 text-primary"></i>Add New Schedule</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Schedule Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label">Vessel</label>
                <select name="vessel_id" class="form-select select2" required>
                    <option value="">Select Vessel</option>
                    <?php foreach ($vessels as $v): ?>
                    <option value="<?php echo $v['vessel_id']; ?>"><?php echo htmlspecialchars($v['vessel_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">From</label><input type="text" name="route_from" class="form-control" value="Surigao" required></div>
            <div class="col-md-3"><label class="form-label">To</label><input type="text" name="route_to" class="form-control" value="Cebu" required></div>
            <div class="col-md-4"><label class="form-label">Departure Date</label><input type="date" name="departure_date" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Departure Time</label><input type="time" name="departure_time" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Scheduled">Scheduled</option><option value="Departed">Departed</option><option value="Arrived">Arrived</option><option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Arrival Date</label><input type="date" name="arrival_date" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Arrival Time</label><input type="time" name="arrival_time" class="form-control" required></div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Schedule</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>