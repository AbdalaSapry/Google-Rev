<?php
require_once 'includes/db.php';

echo "<div dir='rtl' style='font-family: Cairo, sans-serif; padding: 20px; line-height: 1.6;'>";

try {
    $stmt = $pdo->query("SELECT 1");
    echo "<h1 style='color: green;'>✅ تم الاتصال بقاعدة البيانات بنجاح!</h1>";
} catch (Exception $e) {
    echo "<h1 style='color: red;'>❌ فشل الاتصال بقاعدة البيانات!</h1>";
    echo "<p>الخطأ: " . $e->getMessage() . "</p>";
    exit();
}

echo "<h3>🔍 فحص وإصلاح الجداول:</h3>";

// Auto-fix for image_proof column
try {
    $pdo->query("SELECT image_proof FROM reviews LIMIT 1");
    echo "<p style='color: green;'>✅ عمود الصورة (image_proof) موجود بالفعل.</p>";
} catch (Exception $e) {
    echo "<p style='color: orange;'>⚠️ عمود الصورة مفقود. جاري الإصلاح التلقائي...</p>";
    try {
        $pdo->exec("ALTER TABLE reviews ADD COLUMN image_proof VARCHAR(255) AFTER comment");
        echo "<p style='color: green; font-weight: bold;'>✅ تم إضافة عمود 'image_proof' بنجاح!</p>";
    } catch (Exception $e2) {
        echo "<p style='color: red;'>❌ فشل الإصلاح التلقائي: " . $e2->getMessage() . "</p>";
        echo "<p>يرجى تشغيل هذا الأمر يدوياً في phpMyAdmin:</p>";
        echo "<pre style='background: #eee; padding: 10px;'>ALTER TABLE reviews ADD COLUMN image_proof VARCHAR(255) AFTER comment;</pre>";
    }
}

echo "<h3>📁 فحص المجلدات:</h3>";

$uploads_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}

if (is_writable($uploads_dir)) {
    echo "<p style='color: green;'>✅ مجلد الرفع (uploads) جاهز وقابل للكتابة.</p>";
} else {
    echo "<p style='color: red;'>❌ مجلد الرفع غير قابل للكتابة! يرجى ضبط الصلاحيات إلى 777.</p>";
}

echo "<br><br><a href='index.php' style='display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>العودة للرئيسية</a>";
echo "</div>";
?>