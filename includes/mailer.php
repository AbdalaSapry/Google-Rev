<?php
require_once 'functions.php';

function sendWelcomeEmail($to_email, $username)
{
    $site_name = getSetting('site_name', 'Google Reviews Manager');
    $sender_email = getSetting('sender_email', 'noreply@yourdomain.com');

    $subject = "مرحباً بك في " . $site_name;
    $message = "
    <html>
    <head>
        <title>تعليمات كتابة التقييمات</title>
    </head>
    <body dir='rtl'>
        <h2>مرحباً $username،</h2>
        <p>شكراً لانضمامك إلينا. للبدء في كسب الأرباح، يرجى اتباع التعليمات التالية:</p>
        <ol>
            <li>قم بتسجيل الدخول إلى حسابك.</li>
            <li>اختر أحد الأماكن المتاحة واضغط على 'فتح في الخرائط'.</li>
            <li><strong>هام جداً:</strong> يجب أن يكون التقييم 5 نجوم مع كتابة تعليق إيجابي.</li>
            <li>بعد كتابة التقييم، عد إلى لوحة التحكم واضغط على 'إرسال تقييم' لتأكيد العملية.</li>
        </ol>
        <p>سيقوم المسؤول بمراجعة تقييمك وإضافة الأرباح لحسابك فور التأكد.</p>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: <' . $sender_email . '>' . "\r\n";

    return @mail($to_email, $subject, $message, $headers);
}
?>