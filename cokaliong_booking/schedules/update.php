<?php
$pageTitle = 'Edit Schedule - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE schedules SET vessel_id=?, route_from=?, route_to=?, departure_date=?, departure_time=?, arrival_date=?, arrival_time=?, status=? WHERE schedule_id=?");
        $stmt->execute([$_POST['vessel_id'], $_POST['route_from'], $_POST['route_to'], $_POST['departure_date'], $_POST['departure_time'], $_POST['arrival_date'], $_POST['arrival_time'], $_POST['status'], $id]);
        header("Location: index.php?msg=".urlencode("Schedule updated successfully!")."&type=success"); exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$stmt = $pdo->prepare("SELECT * FROM schedules WHERE schedule_id = ?");
$stmt->execute([$id]); $s = $stmt->fetch();
if (!$s) { echo '<div class="alert alert-danger">Schedule not found.</div>'; require_once '../includes/footer.php'; exit; }
$vessels = $pdo->query("SELECT vessel_id, vessel_name FROM vessels WHERE status='Active' ORDER BY vessel_name")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Schedules</a></li><li class="breadcrumb-item active">Edit #<?php echo $s['schedule_id']; ?></li></ol></nav>
<h3 class="mb-4"><i class="fas fa-edit me-2 text-primary"></i>Edit Schedule</h3>
<?php if (isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Schedule Information</div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6"><label class="form-label">Vessel</label>
                <select name="vessel_id" class="form-select select2" required>
                    <?php foreach ($vessels as $v): ?>
                    <option value="<?php echo $v['vessel_id']; ?>" <?php echo $s['vessel_id']==$v['vessel_id']?'selected':''; ?>><?php echo htmlspecialchars($v['vessel_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">From</label><input type="text" name="route_from" class="form-control" value="<?php echo htmlspecialchars($s['route_from']); ?>" required></div>
            <div class="col-md-3"><label class="form-label">To</label><input type="text" name="route_to" class="form-control" value="<?php echo htmlspecialchars($s['route_to']); ?>" required></div>
            <div class="col-md-4"><label class="form-label">Departure Date</label><input type="date" name="departure_date" class="form-control" value="<?php echo $s['departure_date']; ?>" required></div>
            <div class="col-md-4"><label class="form-label">Departure Time</label><input type="time" name="departure_time" class="form-control" value="<?php echo $s['departure_time']; ?>" required></div>
            <div class="col-md-4"><label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Scheduled" <?php echo $s['status']=='Scheduled'?'selected':''; ?>>Scheduled</option>
                    <option value="Departed" <?php echo $s['status']=='Departed'?'selected':''; ?>>Departed</option>
                    <option value="Arrived" <?php echo $s['status']=='Arrived'?'selected':''; ?>>Arrived</option>
                    <option value="Cancelled" <?php echo $s['status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Arrival Date</label><input type="date" name="arrival_date" class="form-control" value="<?php echo $s['arrival_date']; ?>" required></div>
            <div class="col-md-4"><label class="form-label">Arrival Time</label><input type="time" name="arrival_time" class="form-control" value="<?php echo $s['arrival_time']; ?>" required></div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Schedule</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>