<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit();
}

/* =========================
   🔥 Anti-spam
   ========================= */

// Honeypot
if (!empty($_POST['website'] ?? '')) {
    exit();
}

// Timer anti-bot
$formTime = (int)($_POST['form_time'] ?? 0);
if ($formTime > 0 && (time() - $formTime) < 3) {
    exit();
}

/* =========================
   Nettoyage
   ========================= */

$name = trim($_POST['contact-name'] ?? '');
$email = filter_var($_POST['contact-email'] ?? '', FILTER_SANITIZE_EMAIL);
$subject = strip_tags($_POST['subject'] ?? '');
$message_text = trim($_POST['contact-message'] ?? '');

/* =========================
   Validations
   ========================= */

// Nom valide (anti emojis / bots)
if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]{2,60}$/u", $name)) {
    exit();
}

// Email valide
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit();
}

// Bloquer les liens
if (preg_match('/https?:\/\/|www\./i', $message_text)) {
    exit();
}

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host       = 'smtp.office365.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'formation@safeevents.fr';
    $mail->Password   = 'FS2026@DspBaraka**';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->CharSet = 'UTF-8';

    $mail->setFrom('formation@safeevents.fr', 'SafeEvents');
    $mail->addAddress('formation@safeevents.fr');
    $mail->addReplyTo($email, $name);

    $mail->isHTML(false);
    $mail->Subject = "[SAFE'EVENTS] Nouveau message - $subject";

    $mail->Body =
        "Nouveau message depuis le formulaire de contact :\n\n" .
        "Nom : $name\n" .
        "Email : $email\n" .
        "Sujet : $subject\n\n" .
        "Message :\n$message_text\n";

    $mail->send();

    header("Location: contact.html?success=1");
    exit();

} catch (Exception $e) {
    echo "Erreur SMTP : " . $mail->ErrorInfo;
}
?>
