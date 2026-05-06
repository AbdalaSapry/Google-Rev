<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('clients.php');
}

$client_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'client'");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

if (!$client) {
    redirect('clients.php');
}

$reviews = getUserReviews($client_id);
$total_earnings = calculateEarnings($client_id);

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>تفاصيل العميل: <?php echo $client['username']; ?></h2>
        <p class="text-muted"><?php echo $client['email']; ?></p>
        <hr>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card p-3 bg-success text-white text-center">
            <h3><?php echo $total_earnings; ?> ج.م</h3>
            <p>إجمالي الأرباح المستحقة</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 bg-info text-white text-center">
            <h3><?php echo count($reviews); ?></h3>
            <p>إجمالي التقييمات</p>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12 text-end">
        <a href="../report.php?user_id=<?php echo $client_id; ?>" class="btn btn-danger">تحميل التقرير (TXT)</a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card p-4">
            <h4>تقييمات العميل</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>المكان</th>
                        <th>التقييم</th>
                        <th>الصورة</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?php echo $review['place_name']; ?></td>
                            <td><?php echo str_repeat('⭐', $review['rating']); ?></td>
                            <td>
                                <?php if ($review['image_proof']): ?>
                                    <a href="../uploads/<?php echo $review['image_proof']; ?>" target="_blank"
                                        class="btn btn-sm btn-outline-info">عرض الصورة</a>
                                <?php else: ?>
                                    <span class="text-muted">لا توجد صورة</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($review['status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                <?php elseif ($review['status'] === 'verified'): ?>
                                    <span class="badge bg-success">مؤكد</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">مرفوض</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $review['created_at']; ?></td>
                            <td>
                                <?php if ($review['status'] === 'pending'): ?>
                                    <a href="verify_review.php?id=<?php echo $review['id']; ?>&status=verified"
                                        class="btn btn-sm btn-success">تأكيد</a>
                                    <a href="verify_review.php?id=<?php echo $review['id']; ?>&status=rejected"
                                        class="btn btn-sm btn-danger">رفض</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="clients.php" class="btn btn-secondary">العودة لقائمة العملاء</a>
</div>

<?php include '../includes/footer.php'; ?>