<?php
// Simple Telegram bot in PHP with hardcoded token (INSECURE).
// WARNING: Bu faylda bot tokeni bevosita yozilgan. Agar kodni jamoat joyiga yuklasangiz
// yoki kimdir bilan bo'lishsangiz, tokenni almashtiring (BotFather orqali yangi token oling).
// Tavsiya: production uchun environment variable yoki server-side secret manager ishlating.

$token = '7242013031:AAGv2P0F-L51BkDLsc5z21rJSxbObCbkgz'; // <-- Token shu yerga qo'yilgan
$apiURL = "https://api.telegram.org/bot{$token}/";

// Telegramdan kelayotgan update'ni o'qiymiz
$update = json_decode(file_get_contents('php://input'), true);

if (!$update) {
    // Agar webhook orqali chaqirilmasa, hech narsa qilmaymiz
    exit;
}

// Xabar bo'lsa ishlov beramiz
if (isset($update['message'])) {
    $message = $update['message'];
    $chat_id = $message['chat']['id'];
    $text = isset($message['text']) ? $message['text'] : '';
    $first_name = isset($message['from']['first_name']) ? $message['from']['first_name'] : '';

    if ($text === '/start') {
        $reply = "Salom, {$first_name}! Men PHP bilan yozilgan botman.\n/help - yordam uchun";
        sendMessage($chat_id, $reply);
    } elseif ($text === '/help') {
        sendMessage($chat_id, "Bu demo bot. Siz yozgan xabarni qaytara oladi va oddiy buyruqlarni ishlaydi.");
    } else {
        // Oddiy echo funksiyasi
        sendMessage($chat_id, "Siz yozdingiz: " . $text);
    }
}

// Telegram API ga so'rov yuborish uchun yordamchi funksiya (cURL ishlatadi)
function apiRequest($method, $params = array()) {
    global $apiURL;
    $url = $apiURL . $method;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
    $result = curl_exec($ch);
    if ($result === false) {
        error_log('Curl error: ' . curl_error($ch));
    }
    curl_close($ch);
    return $result;
}

function sendMessage($chat_id, $text, $reply_markup = null) {
    $params = array(
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    );
    if ($reply_markup) $params['reply_markup'] = json_encode($reply_markup);
    return apiRequest('sendMessage', $params);
}

// QA'IDASI: Webhook o'rnatish uchun brauzerga quyidagicha yozing (TOKEN o'rniga yuqoridagi token ishlatilgan):
// https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://your-domain.com/path/to/php_telegram_bot_with_token.php

// Eslatma: agar bot ishlamay qolsa yoki token maxfiyligi buzilgan deb hisoblasangiz, BotFather orqali tokenni yangilang.

?>