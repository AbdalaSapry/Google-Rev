<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    die("Access Denied");
}

$user_id = $_GET['user_id'] ?? $_SESSION['user_id'];

// Only admin can view other users' reports
if ($user_id != $_SESSION['user_id'] && !isAdmin()) {
    die("Access Denied");
}

$stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$reviews = getUserReviews($user_id);
$total_earnings = calculateEarnings($user_id);

header('Content-Type: text/plain'); // Using plain text for simplicity in this demo, but formatted like a report
header('Content-Disposition: attachment; filename="report_' . $user['username'] . '.txt"');

echo "تقرير أرباح وتقييمات Google Reviews Manager\n";
echo "==========================================\n\n";
echo "اسم العميل: " . $user['username'] . "\n";
echo "إجمالي الأرباح: " . $total_earnings . " ج.م\n";
echo "عدد التقييمات: " . count($reviews) . "\n\n";
echo "تفاصيل التقييمات:\n";
echo "-----------------\n";

foreach ($reviews as $review) {
    echo "المكان: " . $review['place_name'] . " | التقييم: " . $review['rating'] . " نجوم | الحالة: " . $review['status'] . " | التاريخ: " . $review['created_at'] . "\n";
}

echo "\nتم إنشاء هذا التقرير تلقائياً بتاريخ: " . date('Y-m-d H:i:s');
?>