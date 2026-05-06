<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/functions.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_client'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $username]);
    if ($stmt->fetch()) {
        $error = 'اسم المستخدم أو البريد الإلكتروني موجود بالفعل';
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'client')");
        if ($stmt->execute([$username, $email, $hashed_password])) {
            $success = 'تم إضافة العميل بنجاح';
        } else {
            $error = 'حدث خطأ أثناء إضافة العميل';
        }
    }
}

$stmt = $pdo->query("SELECT u.*, 
    (SELECT COUNT(*) FROM reviews WHERE user_id = u.id) as total_reviews,
    (SELECT SUM(p.price_per_review) FROM reviews r JOIN places p ON r.place_id = p.id WHERE r.user_id = u.id AND r.status = 'verified') as total_earnings
    FROM users u WHERE u.role = 'client' ORDER BY u.created_at DESC");
$clients = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>إدارة العملاء</h2>
        <hr>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4 mb-4">
            <h4>إضافة عميل جديد</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="add_client" class="btn btn-primary w-100">إضافة عميل</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4">
            <h4>قائمة العملاء</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>اسم المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>إجمالي التقييمات</th>
                        <th>الأرباح المستحقة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr>
                            <td><?php echo $client['username']; ?></td>
                            <td><?php echo $client['email']; ?></td>
                            <td><?php echo $client['total_reviews']; ?></td>
                            <td><?php echo $client['total_earnings'] ?? 0; ?> ج.م</td>
                            <td>
                                <a href="client_details.php?id=<?php echo $client['id']; ?>"
                                    class="btn btn-sm btn-info">التفاصيل</a>
                                <a href="delete_client.php?id=<?php echo $client['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا العميل؟')">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>