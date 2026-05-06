<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/functions.php';

$total_places = $pdo->query("SELECT COUNT(*) FROM places")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
$total_reviews = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
$pending_reviews = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'pending'")->fetchColumn();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>لوحة تحكم المسؤول</h2>
        <hr>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="row text-center mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <h3><?php echo $total_places; ?></h3>
            <p>الأماكن</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h3><?php echo $total_users; ?></h3>
            <p>العملاء</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
            <h3><?php echo $total_reviews; ?></h3>
            <p>إجمالي التقييمات</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-warning text-white">
            <h3><?php echo $pending_reviews; ?></h3>
            <p>تقييمات معلقة</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h4>إدارة الأماكن</h4>
            <p>إضافة أماكن جديدة وتحديد أسعار التقييمات.</p>
            <a href="places.php" class="btn btn-primary">انتقل إلى الأماكن</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h4>إدارة العملاء</h4>
            <p>تتبع أداء العملاء والأرباح المستحقة.</p>
            <a href="clients.php" class="btn btn-success">انتقل إلى العملاء</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h4>إعدادات النظام</h4>
            <p>تعديل رقم الواتساب واسم الموقع والإيميل.</p>
            <a href="settings.php" class="btn btn-secondary">الإعدادات</a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h4>تقييمات بانتظار المراجعة</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>العميل</th>
                        <th>المكان</th>
                        <th>التقييم</th>
                        <th>الصورة</th>
                        <th>التاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT r.*, u.username, p.name as place_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN places p ON r.place_id = p.id WHERE r.status = 'pending' ORDER BY r.created_at DESC LIMIT 10");
                    $pending_list = $stmt->fetchAll();
                    foreach ($pending_list as $rev):
                        ?>
                        <tr>
                            <td><?php echo $rev['username']; ?></td>
                            <td><?php echo $rev['place_name']; ?></td>
                            <td><?php echo str_repeat('⭐', $rev['rating']); ?></td>
                            <td>
                                <?php if ($rev['image_proof']): ?>
                                    <a href="../uploads/<?php echo $rev['image_proof']; ?>" target="_blank"
                                        class="btn btn-sm btn-outline-info">عرض الصورة</a>
                                <?php else: ?>
                                    <span class="text-muted">لا توجد صورة</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $rev['created_at']; ?></td>
                            <td>
                                <a href="verify_review.php?id=<?php echo $rev['id']; ?>&status=verified"
                                    class="btn btn-sm btn-success">تأكيد</a>
                                <a href="verify_review.php?id=<?php echo $rev['id']; ?>&status=rejected"
                                    class="btn btn-sm btn-danger">رفض</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pending_list)): ?>
                        <tr>
                            <td colspan="6" class="text-center">لا توجد تقييمات معلقة حالياً</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>