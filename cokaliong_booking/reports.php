<?php
/**
 * Cokaliong Online Booking System - Reports & Sample Queries
 * Demonstrates all required MySQL queries from the assignment
 */
$pageTitle = 'Reports & Queries - Cokaliong Online Booking System';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Query 4: Vessels with capacity over 500
$vesselsOver500 = $pdo->query("SELECT * FROM vessels WHERE capacity > 500 ORDER BY capacity DESC")->fetchAll();

// Query 5: Count total passengers
$totalPassengers = $pdo->query("SELECT COUNT(*) AS total FROM passengers")->fetch()['total'];

// Query 6: Passengers from Surigao
$surigaoPassengers = $pdo->query("SELECT * FROM passengers WHERE city = 'Surigao'")->fetchAll();

// Query 7: Accommodations under 1000 pesos
$cheapAccommodations = $pdo->query("SELECT * FROM accommodations WHERE price < 1000 ORDER BY price ASC")->fetchAll();

// Query 8: Bookings on specific date (default to 2026-05-28 if no filter)
$specificDate = $_GET['booking_date'] ?? '2026-05-28';
$stmt = $pdo->prepare("SELECT b.*, p.first_name, p.last_name, v.vessel_name 
                        FROM bookings b 
                        JOIN passengers p ON b.passenger_id = p.passenger_id 
                        JOIN schedules s ON b.schedule_id = s.schedule_id 
                        JOIN vessels v ON s.vessel_id = v.vessel_id 
                        WHERE DATE(b.booking_date) = ? 
                        ORDER BY b.booking_date DESC");
$stmt->execute([$specificDate]);
$bookingsOnDate = $stmt->fetchAll();

// Query 9: Vessels alphabetically
$vesselsAlpha = $pdo->query("SELECT * FROM vessels ORDER BY vessel_name ASC")->fetchAll();

// Query 10: Distinct cities
$distinctCities = $pdo->query("SELECT DISTINCT city FROM passengers ORDER BY city ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="./index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Reports & Queries</li>
    </ol>
</nav>

<h3 class="mb-4"><i class="fas fa-chart-bar me-2 text-primary"></i>Sample MySQL Queries & Reports</h3>

<div class="row g-4">
    <!-- Query 5: Total Passengers (Summary Card) -->
    <div class="col-md-6 col-lg-3">
        <div class="card text-center h-100 border-primary">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Total Passengers Registered</h6>
                <h1 class="display-4 text-primary"><?php echo $totalPassengers; ?></h1>
                <p class="small text-muted mb-0">Query: <code>SELECT COUNT(*) FROM passengers</code></p>
            </div>
        </div>
    </div>

    <!-- Query 10: Distinct Cities -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-map-marker-alt me-2"></i>Distinct Cities
            </div>
            <div class="card-body">
                <p class="small text-muted">Query: <code>SELECT DISTINCT city FROM passengers</code></p>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($distinctCities as $city): ?>
                        <span class="badge bg-info"><?php echo htmlspecialchars($city); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Query 8: Bookings on Specific Date -->
    <div class="col-md-12 col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-day me-2"></i>Bookings on Specific Date</span>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-auto">
                        <label class="col-form-label">Query:</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" name="booking_date" class="form-control" value="<?php echo $specificDate; ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-sm table-hover datatable">
                        <thead>
                            <tr><th>ID</th><th>Passenger</th><th>Vessel</th><th>Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookingsOnDate as $b): ?>
                            <tr>
                                <td>#<?php echo $b['booking_id']; ?></td>
                                <td><?php echo htmlspecialchars($b['first_name'].' '.$b['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($b['vessel_name']); ?></td>
                                <td>₱<?php echo number_format($b['total_amount'],2); ?></td>
                                <td><span class="badge bg-success"><?php echo $b['status']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($bookingsOnDate)): ?>
                            <tr><td colspan="5" class="text-center text-muted">No bookings on this date.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Query 4: Vessels Capacity > 500 -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-ship me-2"></i>Vessels with Capacity > 500
            </div>
            <div class="card-body">
                <p class="small text-muted">Query: <code>SELECT * FROM vessels WHERE capacity > 500</code></p>
                <table class="table table-sm table-hover">
                    <thead><tr><th>Vessel Name</th><th>Type</th><th>Capacity</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($vesselsOver500 as $v): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($v['vessel_name']); ?></td>
                            <td><?php echo $v['vessel_type']; ?></td>
                            <td><span class="badge bg-primary"><?php echo $v['capacity']; ?></span></td>
                            <td><span class="badge bg-<?php echo $v['status']=='Active'?'success':'secondary'; ?>"><?php echo $v['status']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Query 6: Passengers from Surigao -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-users me-2"></i>Passengers from Surigao
            </div>
            <div class="card-body">
                <p class="small text-muted">Query: <code>SELECT * FROM passengers WHERE city = 'Surigao'</code></p>
                <div class="table-responsive">
                    <table class="table table-sm table-hover datatable">
                        <thead><tr><th>Name</th><th>Contact</th><th>Address</th></tr></thead>
                        <tbody>
                            <?php foreach ($surigaoPassengers as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['first_name'].' '.$p['last_name']); ?></td>
                                <td><?php echo $p['contact_number']; ?></td>
                                <td><?php echo htmlspecialchars($p['address']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Query 7: Accommodations < 1000 -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bed me-2"></i>Accommodations Under ₱1,000
            </div>
            <div class="card-body">
                <p class="small text-muted">Query: <code>SELECT * FROM accommodations WHERE price < 1000</code></p>
                <table class="table table-sm table-hover">
                    <thead><tr><th>Type</th><th>Price</th><th>Capacity</th></tr></thead>
                    <tbody>
                        <?php foreach ($cheapAccommodations as $a): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['accommodation_type']); ?></td>
                            <td class="text-success fw-bold">₱<?php echo number_format($a['price'],2); ?></td>
                            <td><?php echo $a['capacity_per_room']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Query 9: Vessels Alphabetically -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-sort-alpha-down me-2"></i>Vessels Listed Alphabetically
            </div>
            <div class="card-body">
                <p class="small text-muted">Query: <code>SELECT * FROM vessels ORDER BY vessel_name ASC</code></p>
                <table class="table table-sm table-hover">
                    <thead><tr><th>#</th><th>Vessel Name</th><th>Capacity</th></tr></thead>
                    <tbody>
                        <?php $i=1; foreach ($vesselsAlpha as $v): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($v['vessel_name']); ?></td>
                            <td><?php echo $v['capacity']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>