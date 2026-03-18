<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;
$type = $data['type'] ?? '';
$date = $data['date'] ?? '';
$debut = $data['debut'] ?? '';
$fin = $data['fin'] ?? '';

if (!$id || !$type || !$date || !$debut || !$fin) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE indisponibilites SET type_personne = ?, date_indispo = ?, heure_debut = ?, heure_fin = ? WHERE id = ?");
    $updated = $stmt->execute([$type, $date, $debut, $fin, $id]);

    if ($updated) {
        echo json_encode(['success' => true, 'message' => 'Mise à jour réussie']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune modification effectuée']);
    }
} catch (Exception $e) {
    error_log("Erreur update: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}
?>