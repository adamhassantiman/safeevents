<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$id = $_POST['id'] ?? 0;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM indisponibilites WHERE id = ?");
    $deleted = $stmt->execute([$id]);
    
    if ($deleted && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Supprimé avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun enregistrement trouvé']);
    }
} catch (Exception $e) {
    error_log("Erreur delete: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}
?>