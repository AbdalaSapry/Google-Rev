<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/functions.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_place'])) {
    $name = $_POST['name'];
    $url = $_POST['google_maps_url'];
    $price = $_POST['price_per_review'];
    $instructions = $_POST['instructions'];

    $stmt = $pdo->prepare("INSERT INTO places (name, google_maps_url, price_per_review, instructions) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $url, $price, $instructions])) {
        $success = 'تم إضافة المكان بنجاح';
    } else {
        $error = 'حدث خطأ أثناء إضافة المكان';
    }
}

$places = getPlaces();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>إدارة الأماكن</h2>
        <hr>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h4>إضافة مكان جديد</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">اسم المكان</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">رابط Google Maps</label>
                    <input type="url" name="google_maps_url" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">السعر لكل تقييم (EGP)</label>
                    <input type="number" step="0.01" name="price_per_review" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">تعليمات للعميل</label>
                    <textarea name="instructions" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="add_place" class="btn btn-primary w-100">إضافة</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4">
            <h4>الأماكن الحالية</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>السعر</th>
                        <th>الرابط</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($places as $place): ?>
                        <tr>
                            <td><?php echo $place['name']; ?></td>
                            <td><?php echo $place['price_per_review']; ?> ج.م</td>
                            <td><a href="<?php echo $place['google_maps_url']; ?>" target="_blank">فتح الرابط</a></td>
                            <td>
                                <a href="delete_place.php?id=<?php echo $place['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا المكان؟')">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>