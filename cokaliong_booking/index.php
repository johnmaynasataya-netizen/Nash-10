<?php
/**
 * Cokaliong Online Booking System - Main Dashboard / Menu
 * Surigao–Cebu Route
 */
$pageTitle = 'Dashboard - Cokaliong Online Booking System';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch counts for dashboard cards
$counts = [];
$counts['passengers'] = $pdo->query("SELECT COUNT(*) FROM passengers")->fetchColumn();
$counts['vessels'] = $pdo->query("SELECT COUNT(*) FROM vessels")->fetchColumn();
$counts['accommodations'] = $pdo->query("SELECT COUNT(*) FROM accommodations")->fetchColumn();
$counts['schedules'] = $pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
$counts['bookings'] = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$counts['ticket_details'] = $pdo->query("SELECT COUNT(*) FROM ticket_details")->fetchColumn();

// Recent bookings
$recentBookings = $pdo->query("
    SELECT b.booking_id, p.first_name, p.last_name, b.booking_date, b.status, b.total_amount
    FROM bookings b
    JOIN passengers p ON b.passenger_id = p.passenger_id
    ORDER BY b.booking_date DESC
    LIMIT 5
")->fetchAll();
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active"><i class="fas fa-home me-1"></i>Dashboard</li>
    </ol>
</nav>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-primary mb-3"><i class="fas fa-ship me-2"></i>Cokaliong Online Booking System</h2>
        <p class="text-muted">Surigao–Cebu Route Database Management System. Manage passengers, vessels, accommodations, schedules, and bookings.</p>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <i class="fas fa-users dashboard-icon mb-3"></i>
                <h5 class="card-title">Passengers</h5>
                <h2 class="text-primary"><?php echo $counts['passengers']; ?></h2>
                <a href="./passengers/index.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <i class="fas fa-ship dashboard-icon mb-3"></i>
                <h5 class="card-title">Vessels</h5>
                <h2 class="text-primary"><?php echo $counts['vessels']; ?></h2>
                <a href="./vessels/index.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <i class="fas fa-bed dashboard-icon mb-3"></i>
                <h5 class="card-title">Accommodations</h5>
                <h2 class="text-primary"><?php echo $counts['accommodations']; ?></h2>
                <a href="./accommodations/index.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <i class="fas fa-calendar-alt dashboard-icon mb-3"></i>
                <h5 class="card-title">Schedules</h5>
                <h2 class="text-primary"><?php echo $counts['schedules']; ?></h2>
                <a href="./schedules/index.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <i class="fas fa-ticket-alt dashboard-icon mb-3"></i>
                <h5 class="card-title">Bookings</h5>
                <h2 class="text-primary"><?php echo $counts['bookings']; ?></h2>
                <a href="./bookings/index.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <i class="fas fa-receipt dashboard-icon mb-3"></i>
                <h5 class="card-title">Ticket Details</h5>
                <h2 class="text-primary"><?php echo $counts['ticket_details']; ?></h2>
                <a href="./ticket_details/index.php" class="btn btn-sm btn-primary mt-2">Manage</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Bookings -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-clock me-2"></i>Recent Bookings</span>
                <a href="./bookings/index.php" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Passenger</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentBookings as $b): ?>
                        <tr>
                            <td>#<?php echo $b['booking_id']; ?></td>
                            <td><?php echo htmlspecialchars($b['first_name'] . ' ' . $b['last_name']); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($b['booking_date'])); ?></td>
                            <td>₱<?php echo number_format($b['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo ($b['status']=='Confirmed') ? 'success' : 
                                         (($b['status']=='Pending') ? 'warning' : 
                                         (($b['status']=='Cancelled') ? 'danger' : 'info')); 
                                ?>">
                                    <?php echo $b['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentBookings)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No bookings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="./passengers/create.php" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i>Add New Passenger
                    </a>
                    <a href="./bookings/create.php" class="btn btn-outline-primary">
                        <i class="fas fa-plus-circle me-2"></i>Create New Booking
                    </a>
                    <a href="./schedules/create.php" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-plus me-2"></i>Add Schedule
                    </a>
                    <a href="./reports.php" class="btn btn-outline-warning">
                        <i class="fas fa-chart-pie me-2"></i>View Reports & Queries
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>