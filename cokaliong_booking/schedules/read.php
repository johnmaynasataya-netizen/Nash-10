<?php
$pageTitle = 'View Schedule - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT s.*, v.vessel_name FROM schedules s JOIN vessels v ON s.vessel_id = v.vessel_id WHERE s.schedule_id = ?");
$stmt->execute([$id]); $s = $stmt->fetch();
if (!$s) { echo '<div class="alert alert-danger">Schedule not found.</div>'; require_once '../includes/footer.php'; exit; }
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item"><a href="index.php">Schedules</a></li><li class="breadcrumb-item active">View #<?php echo $s['schedule_id']; ?></li></ol></nav>
<div class="row justify-content-center"><div class="col-md-7">
<div class="card">
    <div class="card-header d-flex justify-content-between"><span><i class="fas fa-calendar-alt me-2"></i>Schedule Details</span><span class="badge bg-primary">ID: <?php echo $s['schedule_id']; ?></span></div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><td width="150" class="fw-bold">Vessel:</td><td><?php echo htmlspecialchars($s['vessel_name']); ?></td></tr>
            <tr><td class="fw-bold">Route:</td><td><span class="badge bg-secondary"><?php echo $s['route_from']; ?> → <?php echo $s['route_to']; ?></span></td></tr>
            <tr><td class="fw-bold">Departure:</td><td><?php echo date('F d, Y 	 h:i A', strtotime($s['departure_date'].' '.$s['departure_time'])); ?></td></tr>
            <tr><td class="fw-bold">Arrival:</td><td><?php echo date('F d, Y 	 h:i A', strtotime($s['arrival_date'].' '.$s['arrival_time'])); ?></td></tr>
            <tr><td class="fw-bold">Status:</td><td><span class="badge bg-<?php echo $s['status']=='Scheduled'?'primary':($s['status']=='Departed'?'warning':($s['status']=='Arrived'?'success':'danger')); ?>"><?php echo $s['status']; ?></span></td></tr>
        </table>
        <div class="mt-3">
            <a href="update.php?id=<?php echo $s['schedule_id']; ?>" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="index.php" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
</div></div>
<?php require_once '../includes/footer.php'; ?>