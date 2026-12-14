<?php
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/config.php';
require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["ok" => false, "mensaje" => "Método no permitido."]);
    exit;
}

// Protección antispam (honeypot)
if (!empty($_POST['_honey'])) {
    echo json_encode(["ok" => true]);
    exit;
}

$nombre  = htmlspecialchars(trim($_POST['nombre'] ?? ''));
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$asunto  = htmlspecialchars(trim($_POST['asunto'] ?? ''));
$mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

if (empty($nombre) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($asunto) || empty($mensaje)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "mensaje" => "Completa todos los campos correctamente."]);
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom(SMTP_USER, NOMBRE_SITIO);
    $mail->addAddress(CORREO_DESTINO);
    $mail->addReplyTo($email, $nombre);

    $mail->isHTML(true);
    $mail->Subject = "Portafolio: " . $asunto;
    $mail->Body    = "
        <h3>Nuevo mensaje desde tu portafolio</h3>
        <p><strong>Nombre:</strong> {$nombre}</p>
        <p><strong>Correo:</strong> {$email}</p>
        <p><strong>Asunto:</strong> {$asunto}</p>
        <p><strong>Mensaje:</strong><br>" . nl2br($mensaje) . "</p>
    ";

    $mail->send();
    echo json_encode(["ok" => true, "mensaje" => "Mensaje enviado. Gracias por escribir."]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["ok" => false, "mensaje" => "No se pudo enviar el correo. Inténtalo más tarde."]);
}