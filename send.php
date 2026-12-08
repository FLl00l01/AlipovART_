<?php
/**
 * Обработчик формы заявки. Работает на обычном шаред-хостинге через mail().
 * БД не используется (одностраничник без админки). Резервная копия — в
 * leads.csv (создаётся рядом автоматически). Письмо уходит на e-mail из config.php.
 */
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'error' => 'Метод не разрешён']); exit;
}

$cfg = require __DIR__ . '/config.php';
$to  = $cfg['contacts']['email'] ?? '';

function cfg_get(array $source, array $path, $default = null) {
    $value = $source;
    foreach ($path as $key) {
        if (!is_array($value) || !array_key_exists($key, $value)) {
            return $default;
        }
        $value = $value[$key];
    }
    return $value;
}

function clean($v){ return trim(strip_tags((string)($v ?? ''))); }
function slen($s){ return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s); }
function post_request($url, array $payload) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_TIMEOUT => 10,
        ]);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'error' => $error ?: 'cURL request failed'];
        }

        return ['ok' => $code >= 200 && $code < 300, 'body' => $response, 'http_code' => $code];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($payload),
            'timeout' => 10,
            'ignore_errors' => true,
        ],
    ]);
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return ['ok' => false, 'error' => 'HTTP request failed'];
    }

    $httpCode = 200;
    if (!empty($http_response_header[0]) && preg_match('~\s(\d{3})\s~', $http_response_header[0], $m)) {
        $httpCode = (int) $m[1];
    }

    return ['ok' => $httpCode >= 200 && $httpCode < 300, 'body' => $response, 'http_code' => $httpCode];
}
function send_vk_notification(array $cfg, $body) {
    $enabled = (bool) cfg_get($cfg, ['notifications', 'vk', 'enabled'], false);
    $token = trim((string) cfg_get($cfg, ['notifications', 'vk', 'access_token'], ''));
    $peerId = (int) cfg_get($cfg, ['notifications', 'vk', 'peer_id'], 0);
    $version = trim((string) cfg_get($cfg, ['notifications', 'vk', 'api_version'], '5.199'));

    if (!$enabled) {
        return ['ok' => false, 'skipped' => true, 'reason' => 'disabled'];
    }
    if ($token === '' || $peerId <= 0) {
        return ['ok' => false, 'skipped' => true, 'reason' => 'not_configured'];
    }

    try {
        $randomId = random_int(1, PHP_INT_MAX);
    } catch (Exception $e) {
        $randomId = time();
    }

    $response = post_request('https://api.vk.com/method/messages.send', [
        'access_token' => $token,
        'v' => $version,
        'peer_id' => $peerId,
        'random_id' => $randomId,
        'message' => $body,
    ]);
    if (empty($response['ok']) || empty($response['body'])) {
        return ['ok' => false, 'error' => $response['error'] ?? 'VK request failed'];
    }

    $decoded = json_decode($response['body'], true);
    if (!is_array($decoded)) {
        return ['ok' => false, 'error' => 'Invalid VK response'];
    }
    if (!empty($decoded['error'])) {
        $message = $decoded['error']['error_msg'] ?? 'VK API error';
        return ['ok' => false, 'error' => $message];
    }

    return ['ok' => true];
}

$name    = clean($_POST['name']    ?? '');
$phone   = clean($_POST['phone']   ?? '');
$message = clean($_POST['message'] ?? '');
$consent = isset($_POST['consent']);
$trap    = clean($_POST['website'] ?? ''); // honeypot (скрытое поле для ботов)

if ($trap !== '') { echo json_encode(['ok' => true]); exit; } // тихо игнорируем бота

if ($name === '' || $phone === '') {
    echo json_encode(['ok' => false, 'error' => 'Заполните имя и телефон']); exit;
}
if (!$consent) {
    echo json_encode(['ok' => false, 'error' => 'Нужно согласие на обработку ПД']); exit;
}
if (slen($name) > 80 || slen($phone) > 30 || slen($message) > 1500) {
    echo json_encode(['ok' => false, 'error' => 'Слишком длинные данные']); exit;
}

$ip   = $_SERVER['REMOTE_ADDR'] ?? '';
$date = date('d.m.Y H:i');

/* --- Резервная запись в CSV (на случай, если письмо не дошло) --- */
$csv = __DIR__ . '/leads.csv';
@file_put_contents(
    $csv,
    sprintf("%s;%s;%s;%s;%s\n", $date,
        str_replace(';', ',', $name),
        str_replace(';', ',', $phone),
        str_replace([';', "\n"], [',', ' '], $message),
        $ip),
    FILE_APPEND | LOCK_EX
);

/* --- Письмо --- */
$body  = "Новая заявка с сайта AlipovART\n\n";
$body .= "Имя: $name\n";
$body .= "Телефон: $phone\n";
$body .= "Сообщение: " . ($message !== '' ? $message : '—') . "\n";
$body .= "Дата: $date\nIP: $ip\n";

$mailEnabled = (bool) cfg_get($cfg, ['notifications', 'email', 'enabled'], true);
$mailSent = false;
if ($mailEnabled && $to !== '') {
    $subject = '=?UTF-8?B?' . base64_encode('Заявка с сайта AlipovART') . '?=';
    $fromDomain = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $headers  = "From: AlipovART <noreply@{$fromDomain}>\r\n";
    $headers .= "Reply-To: $to\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "MIME-Version: 1.0\r\n";

    $mailSent = @mail($to, $subject, $body, $headers);
}

$vkResult = send_vk_notification($cfg, $body);

// Даже если mail() недоступен на хостинге — заявка уже в leads.csv
echo json_encode([
    'ok' => true,
    'mail' => (bool) $mailSent,
    'vk' => !empty($vkResult['ok']),
]);
