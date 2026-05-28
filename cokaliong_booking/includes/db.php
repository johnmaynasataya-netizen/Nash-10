<?php
/**
 * Cokaliong Online Booking System - Database Connection
 * Basic PHP / PDO / No Frameworks
 */

$host = 'localhost';
$dbname = 'cokaliong_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Connection failed: " . $e->getMessage() . "</div>");
}
?>