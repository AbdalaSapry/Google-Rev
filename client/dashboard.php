<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/functions.php';

$user_id = $_SESSION['user_id'];
$earnings = calculateEarnings($user_id);
$reviews = getUserReviews($user_id);
$places = getPlaces();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>لوحة تحكم العميل: <?php echo $_SESSION['username']; ?></h2>
        <hr>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 bg-success text-white text-center">
            <h3><?php echo $earnings; ?> ج.م</h3>
            <p>إجمالي الأرباح المستحقة</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 bg-info text-white text-center">
            <h3><?php echo count($reviews); ?></h3>
            <p>إجمالي التقييمات</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 bg-primary text-white text-center">
            <h3><?php echo count(array_filter($reviews, fn($r) => $r['status'] === 'verified')); ?></h3>
            <p>تقييمات مؤكدة</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card p-4">
            <h4>الأماكن المتاحة للتقييم</h4>
            <div class="row">
                <?php foreach ($places as $place): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $place['name']; ?></h5>
                                <p class="card-text">السعر: <?php echo $place['price_per_review']; ?> ج.م</p>
                                <a href="<?php echo $place['google_maps_url']; ?>" target="_blank"
                                    class="btn btn-outline-primary btn-sm">فتح في الخرائط</a>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#reviewModal<?php echo $place['id']; ?>">إرسال تقييم</button>
                            </div>
                        </div>
                    </div>

                    <!-- Review Modal -->
                    <div class="modal fade" id="reviewModal<?php echo $place['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="submit_review.php" method="POST" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title">إرسال تقييم لـ <?php echo $place['name']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="place_id" value="<?php echo $place['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">التقييم</label>
                                            <select name="rating" class="form-select" required>
                                                <option value="5">5 نجوم</option>
                                                <option value="4">4 نجوم</option>
                                                <option value="3">3 نجوم</option>
                                                <option value="2">2 نجوم</option>
                                                <option value="1">نجمة واحدة</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">تعليقك (اختياري)</label>
                                            <textarea name="comment" class="form-control"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">صورة التقييم (Screenshot)</label>
                                            <input type="file" name="image_proof" class="form-control" accept="image/*"
                                                required>
                                        </div>
                                        <div class="alert alert-info">
                                            <strong>تعليمات:</strong> <?php echo $place['instructions']; ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">إرسال للمراجعة</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <h4>تقييماتي الأخيرة</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>المكان</th>
                        <th>التقييم</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?php echo $review['place_name']; ?></td>
                            <td><?php echo str_repeat('⭐', $review['rating']); ?></td>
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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>