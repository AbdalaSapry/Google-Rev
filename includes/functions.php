<?php
require_once 'db.php';

function getPlaces()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM places ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function getPlaceById($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM places WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getUserReviews($user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, p.name as place_name FROM reviews r JOIN places p ON r.place_id = p.id WHERE r.user_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function calculateEarnings($user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(p.price_per_review) as total FROM reviews r JOIN places p ON r.place_id = p.id WHERE r.user_id = ? AND r.status = 'verified'");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

function getSetting($key, $default = '')
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result['setting_value'] ?? $default;
}

function sendWhatsAppNotification($message)
{
    $phone = getSetting('admin_whatsapp', '201234567890');
    return "https://wa.me/$phone?text=" . urlencode($message);
}

function verifyReview($review_id)
{
    // Mock verification logic
    // In a real app, this would call Google Places API or a scraper
    global $pdo;
    $stmt = $pdo->prepare("UPDATE reviews SET status = 'verified' WHERE id = ?");
    return $stmt->execute([$review_id]);
}
?>