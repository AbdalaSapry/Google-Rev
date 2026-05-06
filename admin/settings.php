<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/functions.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$key, $value, $value]);
    }
    $success = 'تم حفظ الإعدادات بنجاح';
}

// Fetch current settings
$stmt = $pdo->query("SELECT * FROM settings");
$settings_raw = $stmt->fetchAll();
$settings = [];
foreach ($settings_raw as $s) {
    $settings[$s['setting_key']] = $s['setting_value'];
}

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>إعدادات النظام</h2>
        <hr>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">رقم واتساب الأدمن (مع كود الدولة، مثال: 201234567890)</label>
                    <input type="text" name="settings[admin_whatsapp]" class="form-control"
                        value="<?php echo $settings['admin_whatsapp'] ?? ''; ?>" placeholder="201234567890">
                </div>
                <div class="mb-3">
                    <label class="form-label">اسم الموقع</label>
                    <input type="text" name="settings[site_name]" class="form-control"
                        value="<?php echo $settings['site_name'] ?? 'Google Reviews Manager'; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني للمرسل</label>
                    <input type="email" name="settings[sender_email]" class="form-control"
                        value="<?php echo $settings['sender_email'] ?? 'noreply@yourdomain.com'; ?>">
                </div>
                <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>