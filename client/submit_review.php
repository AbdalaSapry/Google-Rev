<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user_id = $_SESSION['user_id'];
        $username = $_SESSION['username'];
        $place_id = $_POST['place_id'];
        $rating = $_POST['rating'];
        $comment = $_POST['comment'];
        $image_proof = '';

        // Check if user already reviewed this place
        $stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND place_id = ?");
        $stmt->execute([$user_id, $place_id]);
        if ($stmt->fetch()) {
            header("Location: dashboard.php?error=لقد قمت بتقييم هذا المكان بالفعل");
            exit();
        }

        // Handle Image Upload
        if (isset($_FILES['image_proof']) && $_FILES['image_proof']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image_proof']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                $root_dir = dirname(__DIR__);
                $uploads_dir = $root_dir . DIRECTORY_SEPARATOR . 'uploads';

                if (!is_dir($uploads_dir)) {
                    if (!mkdir($uploads_dir, 0777, true)) {
                        throw new Exception("فشل في إنشاء مجلد الرفع (uploads). يرجى التأكد من صلاحيات المجلد الرئيسي.");
                    }
                }

                $new_filename = uniqid('proof_', true) . '.' . $ext;
                $upload_path = $uploads_dir . DIRECTORY_SEPARATOR . $new_filename;

                if (move_uploaded_file($_FILES['image_proof']['tmp_name'], $upload_path)) {
                    $image_proof = $new_filename;

                    // Log the upload to a file as requested
                    $logs_dir = $root_dir . DIRECTORY_SEPARATOR . 'logs';
                    if (!is_dir($logs_dir)) {
                        mkdir($logs_dir, 0777, true);
                    }
                    $log_entry = "[" . date('Y-m-d H:i:s') . "] User: $username, Place ID: $place_id, Image: $new_filename" . PHP_EOL;
                    file_put_contents($logs_dir . DIRECTORY_SEPARATOR . 'uploads.log', $log_entry, FILE_APPEND);

                } else {
                    throw new Exception("فشل في نقل الملف المرفوع. يرجى التأكد من أن مجلد uploads لديه صلاحيات 777.");
                }
            } else {
                throw new Exception("نوع الملف غير مسموح به. يرجى رفع صورة (jpg, png, gif) فقط.");
            }
        } else {
            $error_code = $_FILES['image_proof']['error'] ?? 'unknown';
            $error_msgs = [
                1 => "حجم الملف كبير جداً (php.ini)",
                2 => "حجم الملف كبير جداً (HTML form)",
                3 => "تم رفع جزء من الملف فقط",
                4 => "لم يتم اختيار ملف",
                6 => "المجلد المؤقت مفقود",
                7 => "فشل في الكتابة على القرص",
                8 => "إضافة PHP أوقفت الرفع"
            ];
            $msg = $error_msgs[$error_code] ?? "خطأ غير معروف في الرفع";
            throw new Exception("خطأ في رفع الصورة: " . $msg);
        }

        if (empty($image_proof)) {
            header("Location: dashboard.php?error=يجب رفع صورة التقييم كدليل");
            exit();
        }

        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, place_id, rating, comment, image_proof, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$user_id, $place_id, $rating, $comment, $image_proof])) {
            // Generate WhatsApp link for admin
            $place = getPlaceById($place_id);
            $message = "تقييم جديد من " . $username . " لـ " . $place['name'] . " ($rating نجوم)";
            $wa_link = sendWhatsAppNotification($message);

            header("Location: dashboard.php?success=تم إرسال التقييم للمراجعة بنجاح&wa=" . urlencode($wa_link));
        } else {
            throw new Exception("حدث خطأ أثناء حفظ بيانات التقييم في قاعدة البيانات.");
        }
    } catch (Exception $e) {
        header("Location: dashboard.php?error=" . urlencode($e->getMessage()));
    }
    exit();
}
?>