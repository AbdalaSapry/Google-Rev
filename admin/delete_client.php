<?php
require_once '../includes/auth.php';
requireAdmin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Don't allow deleting the admin themselves
    if ($id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'client'");
        $stmt->execute([$id]);
    }
}

header("Location: clients.php");
exit();
?>