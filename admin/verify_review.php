<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/functions.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $stmt = $pdo->prepare("UPDATE reviews SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
}

header("Location: dashboard.php");
exit();
?>