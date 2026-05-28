<?php
require_once '../includes/db.php';
$id = $_GET['id'] ?? 0;
try {
    $stmt = $pdo->prepare("DELETE FROM ticket_details WHERE ticket_detail_id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=".urlencode("Deleted successfully!")."&type=success");
} catch (PDOException $e) {
    header("Location: index.php?msg=".urlencode("Cannot delete: " . $e->getMessage())."&type=error");
}
exit;
?>