<?php
header('Content-Type: application/json');
require_once '../config/db.php';

// === 1. Récupérer les données ===
$data = json_decode(file_get_contents('php://input'), true);
$required = ['nom', 'email', 'code_postal', 'objet', 'type_personne', 'date_rdv', 'heure_rdv'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => 'Champ manquant : ' . $field]);
        exit;
    }
}

// === 2. Vérifier disponibilité ===
$stmt = $pdo->prepare("
    SELECT 1 FROM indisponibilites 
    WHERE type_personne = ? AND date_indispo = ? 
    AND ? BETWEEN heure_debut AND heure_fin
    UNION ALL
    SELECT 1 FROM rendez_vous 
    WHERE type_personne = ? AND date_rdv = ? AND heure_rdv = ?
");
$stmt->execute([
    $data['type_personne'], $data['date_rdv'], $data['heure_rdv'],
    $data['type_personne'], $data['date_rdv'], $data['heure_rdv']
]);

if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Ce créneau n’est plus disponible.']);
    exit;
}

// === 3. Enregistrer le RDV ===
$stmt = $pdo->prepare("
    INSERT INTO rendez_vous (nom, email, telephone, code_postal, objet, message, type_personne, date_rdv, heure_rdv)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $data['nom'],
    $data['email'],
    $data['telephone'] ?? '',
    $data['code_postal'],
    $data['objet'],
    $data['message'] ?? '',
    $data['type_personne'],
    $data['date_rdv'],
    $data['heure_rdv']
]);

// === 4. ENVOI EMAILS VIA PHPMAILER ===
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../phpmailer/src/Exception.php';
require_once '../phpmailer/src/PHPMailer.php';
require_once '../phpmailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // 🔐 Configuration SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'adamhassantiman23@gmail.com';
    $mail->Password   = 'vmooqmwabvslrahd'; // ✅ Mot de passe d’appli Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // 📩 Destinataires
    $to_interne = ($data['type_personne'] === 'administration')
        ? 'adam.htiman@gmail.com'
        : 'adamhassantiman23@gmail.com';
    $client_email = $data['email'];

    // --- Email 1 : À toi ---
    $mail->setFrom('no-reply@safeevents.fr', 'SAFE\'EVENTS - Nouveau RDV');
    $mail->addAddress($to_interne);
    $mail->Subject = "[RDV] Nouveau rendez-vous - " . ucfirst($data['type_personne']);
    $mail->Body = "
Bonjour,

Un nouveau rendez-vous a été réservé :

• Nom : {$data['nom']}
• Email : {$data['email']}
• Téléphone : {$data['telephone']}
• Code postal : {$data['code_postal']}
• Objet : {$data['objet']}
• Message : " . ($data['message'] ?: 'Aucun') . "

• Date : {$data['date_rdv']} à {$data['heure_rdv']}
• Type : " . ucfirst($data['type_personne']) . "

Cordialement,
L’équipe SAFE'EVENTS
";
    $mail->send();

    // --- Email 2 : Au client ---
    $mail->clearAddresses();
    $mail->addAddress($client_email);
    $mail->Subject = "✅ Confirmation de votre rendez-vous - SAFE'EVENTS";
    $mail->Body = "
Bonjour {$data['nom']},

Votre rendez-vous a bien été confirmé !

📅 Date : {$data['date_rdv']}
⏰ Heure : {$data['heure_rdv']}
📍 Lieu : 100 Rue des Fougères, 69009 Lyon

Nous vous attendons avec plaisir.

Cordialement,
L’équipe SAFE'EVENTS
";
    $mail->send();

    echo json_encode(['success' => true, 'message' => 'Rendez-vous confirmé ! Un email vous a été envoyé.']);

} catch (Exception $e) {
    error_log("Erreur PHPMailer : " . $mail->ErrorInfo);
    echo json_encode(['success' => true, 'message' => 'Rendez-vous enregistré (erreur email).']);
}
?>