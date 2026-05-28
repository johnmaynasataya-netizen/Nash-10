<?php
require_once '../includes/db.php';
$id = $_GET['id'] ?? 0;
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("DELETE FROM ticket_details WHERE booking_id = ?");
    $stmt->execute([$id]);
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ?");
    $stmt->execute([$id]);
    $pdo->commit();
    header("Location: index.php?msg=".urlencode("Booking deleted successfully!")."&type=success");
} catch (PDOException $e) {
    $pdo->rollBack();
    header("Location: index.php?msg=".urlencode("Cannot delete: " . $e->getMessage())."&type=error");
}
exit;
?>