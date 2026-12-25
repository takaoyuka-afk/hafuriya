<?php
mb_language('Japanese');
mb_internal_encoding('UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact/');
    exit;
}

$name    = trim(mb_convert_encoding($_POST['name']    ?? '', 'UTF-8', 'auto'));
$email   = trim($_POST['email']   ?? '');
$message = trim(mb_convert_encoding($_POST['message'] ?? '', 'UTF-8', 'auto'));

if (empty($name) || empty($email) || empty($message)) {
    header('Location: /contact/?error=empty');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /contact/?error=email');
    exit;
}

if (preg_match('/[\r\n]/', $name) || preg_match('/[\r\n]/', $email)) {
    header('Location: /contact/?error=invalid');
    exit;
}

$to      = 'takaoyuka@gmail.com';
$subject = '【漢方舎はふり屋】お問い合わせが届きました';
$body    = "お名前：{$name}\nメールアドレス：{$email}\n\nお問い合わせ内容：\n{$message}";
$headers = implode("\r\n", [
    'From: noreply@hafuriya.com',
    "Reply-To: {$email}",
    'Content-Type: text/plain; charset=UTF-8',
]);

$sent = mb_send_mail($to, $subject, $body, $headers, '-f noreply@hafuriya.com');

if (!$sent) {
    header('Location: /contact/?error=send');
    exit;
}

// 自動返信
$reply_subject = '【漢方舎はふり屋】お問い合わせを受け付けました';
$reply_body    = "{$name} 様\n\nお問い合わせいただきありがとうございます。\n漢方舎はふり屋です。\n\n以下の内容でお問い合わせを受け付けました。\n2営業日以内にご返信いたします。\n\n--------------------\n{$message}\n--------------------\n\n漢方舎はふり屋\nhttps://hafuriya.com";
$reply_headers = implode("\r\n", [
    'From: noreply@hafuriya.com',
    'Content-Type: text/plain; charset=UTF-8',
]);

mb_send_mail($email, $reply_subject, $reply_body, $reply_headers, '-f noreply@hafuriya.com');

header('Location: /thanks/');
exit;
