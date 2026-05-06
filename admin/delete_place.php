<?php
require_once '../includes/auth.php';
requireAdmin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM places WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: places.php");
exit();
?>