<?php
/**
 * Common Header Template
 * Includes Bootstrap 5, DataTables, Select2, SweetAlert2, Font Awesome
 */
if (!isset($pageTitle)) $pageTitle = 'Cokaliong Online Booking System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --cokaliong-blue: #003366;
            --cokaliong-orange: #FF6600;
            --cokaliong-light: #f0f4f8;
        }
        body {
            background-color: var(--cokaliong-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background: linear-gradient(135deg, var(--cokaliong-blue) 0%, #004080 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .nav-link {
            font-weight: 500;
            transition: all 0.3s;
            border-radius: 4px;
            margin: 0 2px;
        }
        .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .card-header {
            background: linear-gradient(135deg, var(--cokaliong-blue) 0%, #004080 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
        }
        .btn-primary {
            background-color: var(--cokaliong-blue);
            border-color: var(--cokaliong-blue);
        }
        .btn-primary:hover {
            background-color: #002244;
            border-color: #002244;
        }
        .btn-warning {
            background-color: var(--cokaliong-orange);
            border-color: var(--cokaliong-orange);
            color: white;
        }
        .btn-warning:hover {
            background-color: #e65c00;
            border-color: #e65c00;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .table thead th {
            background-color: var(--cokaliong-blue);
            color: white;
            font-weight: 600;
            border: none;
        }
        .breadcrumb {
            background: white;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .form-label {
            font-weight: 600;
            color: #555;
        }
        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }
        .dashboard-card {
            border-left: 5px solid var(--cokaliong-orange);
        }
        .dashboard-icon {
            font-size: 2.5rem;
            color: var(--cokaliong-blue);
            opacity: 0.8;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/index.php') !== false && substr_count($_SERVER['PHP_SELF'],'/') <= 2) ? './index.php' : '../index.php'; ?>">
            <i class="fas fa-ship me-2"></i>Cokaliong Booking
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/index.php') !== false && substr_count($_SERVER['PHP_SELF'],'/') <= 2) ? './index.php' : '../index.php'; ?>">
                        <i class="fas fa-home me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/passengers/') !== false) ? './index.php' : './passengers/index.php'; ?>">
                        <i class="fas fa-users me-1"></i>Passengers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/vessels/') !== false) ? './index.php' : './vessels/index.php'; ?>">
                        <i class="fas fa-ship me-1"></i>Vessels
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/accommodations/') !== false) ? './index.php' : './accommodations/index.php'; ?>">
                        <i class="fas fa-bed me-1"></i>Accommodations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/schedules/') !== false) ? './index.php' : './schedules/index.php'; ?>">
                        <i class="fas fa-calendar-alt me-1"></i>Schedules
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/bookings/') !== false) ? './index.php' : './bookings/index.php'; ?>">
                        <i class="fas fa-ticket-alt me-1"></i>Bookings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['PHP_SELF'],'/reports.php') !== false || strpos($_SERVER['PHP_SELF'],'/index.php') !== false) ? './reports.php' : '../reports.php'; ?>">
                        <i class="fas fa-chart-bar me-1"></i>Reports
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
