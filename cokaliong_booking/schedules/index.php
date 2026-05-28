<?php
$pageTitle = 'Schedules - Cokaliong Online Booking System';
require_once '../includes/db.php';
require_once '../includes/header.php';
$schedules = $pdo->query("SELECT s.*, v.vessel_name FROM schedules s JOIN vessels v ON s.vessel_id = v.vessel_id ORDER BY s.departure_date DESC, s.departure_time DESC")->fetchAll();
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li><li class="breadcrumb-item active">Schedules</li></ol></nav>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-calendar-alt me-2 text-primary"></i>Schedules</h3>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add New Schedule</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2"></i>All Schedules</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>ID</th><th>Vessel</th><th>Route</th><th>Departure</th><th>Arrival</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($schedules as $s): ?>
                    <tr>
                        <td><?php echo $s['schedule_id']; ?></td>
                        <td><?php echo htmlspecialchars($s['vessel_name']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo $s['route_from']; ?> → <?php echo $s['route_to']; ?></span></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($s['departure_date'].' '.$s['departure_time'])); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($s['arrival_date'].' '.$s['arrival_time'])); ?></td>
                        <td><span class="badge bg-<?php echo $s['status']=='Scheduled'?'primary':($s['status']=='Departed'?'warning':($s['status']=='Arrived'?'success':'danger')); ?>"><?php echo $s['status']; ?></span></td>
                        <td>
                            <a href="read.php?id=<?php echo $s['schedule_id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                            <a href="update.php?id=<?php echo $s['schedule_id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete('delete.php?id=<?php echo $s['schedule_id']; ?>', 'Schedule #<?php echo $s['schedule_id']; ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>