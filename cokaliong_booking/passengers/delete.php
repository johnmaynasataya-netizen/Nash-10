<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? 0;
try {
    $stmt = $pdo->prepare("DELETE FROM passengers WHERE passenger_id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=".urlencode("Passenger deleted successfully!")."&type=success");
} catch (PDOException $e) {
    header("Location: index.php?msg=".urlencode("Cannot delete: " . $e->getMessage())."&type=error");
}
exit;
?>