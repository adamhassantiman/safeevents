<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$type = $_GET['type'] ?? '';
$date = $_GET['date'] ?? '';

if (!in_array($type, ['administration', 'gerante']) || !$date) {
    echo json_encode(['error' => 'Paramètres invalides']);
    exit;
}

// Créneaux de 9h à 18h, toutes les 30 min
$creneaux = [];
for ($h = 9; $h <= 17; $h++) {
    $creneaux[] = sprintf('%02d:00', $h);
    $creneaux[] = sprintf('%02d:30', $h);
}

// Récupérer indisponibilités + RDV existants
$stmt = $pdo->prepare("
    SELECT heure_debut, heure_fin FROM indisponibilites WHERE type_personne = ? AND date_indispo = ?
    UNION ALL
    SELECT heure_rdv, ADDTIME(heure_rdv, '00:30:00') FROM rendez_vous WHERE type_personne = ? AND date_rdv = ?
");
$stmt->execute([$type, $date, $type, $date]);

$reserved = [];
while ($row = $stmt->fetch()) {
    $start = strtotime($row['heure_debut']);
    $end = strtotime($row['heure_fin']);
    for ($t = $start; $t < $end; $t += 1800) {
        $reserved[date('H:i', $t)] = true;
    }
}

$disponibles = array_filter($creneaux, fn($h) => !isset($reserved[$h]));

echo json_encode(['creneaux' => array_values($disponibles)]);
?>