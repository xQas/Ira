<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Minimalny endpoint do obsługi formularza: wysyła mail przez SMTP (PHPMailer) i zwraca JSON.
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

function get_post(string $k): string {
    return isset($_POST[$k]) ? trim((string)$_POST[$k]) : '';
}

$hp = get_post('hp');
if ($hp !== '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Spam detected']);
    exit;
}

$name = htmlspecialchars(get_post('name'));
$email = htmlspecialchars(get_post('email'));
$subject = htmlspecialchars(get_post('subject') ?: 'Kontakt ze strony');
$message = htmlspecialchars(get_post('message'));

$errors = [];
if ($name === '') $errors[] = 'Brak imienia.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Niepoprawny email.';
if ($message === '') $errors[] = 'Brak treści wiadomości.';

if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// SMTP config - uzupełnij, nie commituj haseł
$smtpHost = 's54.cyber-folks.pl';
$smtpPort = 465;            // 587 dla STARTTLS, 465 dla SSL
$smtpSecure = 'ssl';        // 'tls' lub 'ssl'
$smtpUser = 'ira@irynaromanowart.com';
$smtpPass = getenv('SMTP_PASS');
$recipientEmail = 'Irynaromanow.art@gmail.com';

// Load PHPMailer: prefer composer, fallback to local PHPMailer/src
$attempted = [];
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
    $attempted[] = $autoload;
} else {
    $p1 = __DIR__ . '/../PHPMailer/src';
    $p2 = __DIR__ . '/../phpmailer/src';
    $attempted[] = $p1;
    $attempted[] = $p2;
    if (file_exists($p1 . '/PHPMailer.php')) {
        require_once $p1 . '/Exception.php';
        require_once $p1 . '/PHPMailer.php';
        require_once $p1 . '/SMTP.php';
    } elseif (file_exists($p2 . '/PHPMailer.php')) {
        require_once $p2 . '/Exception.php';
        require_once $p2 . '/PHPMailer.php';
        require_once $p2 . '/SMTP.php';
    }
}

if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'PHPMailer not found. Zainstaluj composer require phpmailer/phpmailer lub skopiuj folder PHPMailer/ obok send_mail.php',
        'attempted' => $attempted,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPSecure = $smtpSecure;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;

    // choose encryption
    if (strtolower($smtpSecure) === 'ssl' || (int)$smtpPort === 465) {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }
    $mail->Port = (int)$smtpPort;

    $mail->setFrom($smtpUser, 'Kontakt ze strony');
    $mail->addAddress($recipientEmail);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addReplyTo($email, $name);
    }

    $mail->isHTML(false);
    $mail->Subject = $subject;
    $mail->Body = "Imię i nazwisko: {$name}\nE-mail: {$email}\n\n{$message}";

    $mail->send();
    echo json_encode(['ok' => true]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    // do not leak credentials, but include PHPMailer error message
    echo json_encode(['ok' => false, 'errorFromSend_mail' => $mail->ErrorInfo ?: $e->getMessage()]);
    exit;
}

?>
