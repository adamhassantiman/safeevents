<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

// === Suppression ===
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM indisponibilites WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: dashboard.php?msg=supprime');
    exit;
}

// === Modification (formulaire inline) ===
$edit_id = $_GET['edit_id'] ?? null;
$edit_data = null;
if ($edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM indisponibilites WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch();
}

// === Sauvegarde modification ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_edit'])) {
    $id = (int)$_POST['id'];
    $type = $_POST['type_personne'] ?? '';
    $date = $_POST['date_indispo'] ?? '';
    $debut = $_POST['heure_debut'] ?? '';
    $fin = $_POST['heure_fin'] ?? '';

    if ($type && $date && $debut && $fin) {
        $stmt = $pdo->prepare("UPDATE indisponibilites SET type_personne = ?, date_indispo = ?, heure_debut = ?, heure_fin = ? WHERE id = ?");
        $stmt->execute([$type, $date, $debut, $fin, $id]);
        header('Location: dashboard.php?msg=modifie');
        exit;
    }
}



// === Ajout nouveau ===
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $type = $_POST['type_personne'] ?? '';
    $date = $_POST['date_indispo'] ?? '';
    $debut = $_POST['heure_debut'] ?? '';
    $fin = $_POST['heure_fin'] ?? '';

    if (!in_array($type, ['administration', 'gerante']) || !$date || !$debut || !$fin) {
        $error = "Veuillez remplir tous les champs.";
    } elseif (strtotime($fin) <= strtotime($debut)) {
        $error = "L'heure de fin doit être après l'heure de début.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO indisponibilites (type_personne, date_indispo, heure_debut, heure_fin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$type, $date, $debut, $fin]);
        $success = "Créneau d'indisponibilité ajouté avec succès.";
    }
}

// Récupération des indisponibilités
$stmt = $pdo->query("SELECT * FROM indisponibilites ORDER BY date_indispo, heure_debut");
$indispos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Admin - Gestion des indisponibilités | SAFE'EVENTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/vendor/bootstrap.min.css">
    <style>
        body { padding-top: 60px; }
        .alert { margin-top: 15px; }
        .action-btn { font-size: 0.8rem; padding: 4px 8px; margin: 0 2px; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-edit { background: #6c757d; color: white; }
        .btn-save { background: #28a745; color: white; }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="admin-header bg-primary text-white py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <h1>🔐 Espace Administrateur</h1>
        <a href="logout.php" class="text-white">Déconnexion</a>
    </div>
</div>

<div class="container mt-4">
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-<?= $_GET['msg'] === 'supprime' ? 'danger' : 'success' ?>">
            <?= $_GET['msg'] === 'supprime' ? 'Créneau supprimé.' : 'Modification enregistrée.' ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Formulaire Ajout -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5>➕ Ajouter un créneau d’indisponibilité</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Type de personne</label>
                        <select name="type_personne" class="form-control" required>
                            <option value="">— Sélectionner —</option>
                            <option value="administration">Administration</option>
                            <option value="gerante">Gérante</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Date</label>
                        <input type="date" name="date_indispo" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6">
                        <label>Heure de début</label>
                        <input type="time" name="heure_debut" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Heure de fin</label>
                        <input type="time" name="heure_fin" class="form-control" required>
                    </div>
                </div>
                <button type="submit" name="add" class="btn btn-primary mt-3">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- Liste -->
    <div class="card">
        <div class="card-header bg-light">
            <h5>📋 Créneaux d’indisponibilité</h5>
        </div>
        <div class="card-body">
            <?php if (empty($indispos)): ?>
                <p class="text-muted">Aucune indisponibilité enregistrée.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Début</th>
                            <th>Fin</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($indispos as $i): ?>
                            <tr>
                                <td><?= ucfirst($i['type_personne']) ?></td>
                                <td><?= date('d/m/Y', strtotime($i['date_indispo'])) ?></td>
                                <td><?= $i['heure_debut'] ?></td>
                                <td><?= $i['heure_fin'] ?></td>
                                <td>
                                    <a href="?edit_id=<?= $i['id'] ?>" class="btn btn-edit action-btn">✏️ Modifier</a>
                                    <a href="?action=delete&id=<?= $i['id'] ?>" 
                                       onclick="return confirm('Supprimer ce créneau ?')" 
                                       class="btn btn-delete action-btn">🗑️ Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Formulaire édition (si edit_id) -->
    <?php if ($edit_data): ?>
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5>✏️ Modifier le créneau</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Type</label>
                            <select name="type_personne" class="form-control" required>
                                <option value="administration" <?= $edit_data['type_personne'] === 'administration' ? 'selected' : '' ?>>Administration</option>
                                <option value="gerante" <?= $edit_data['type_personne'] === 'gerante' ? 'selected' : '' ?>>Gérante</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Date</label>
                            <input type="date" name="date_indispo" class="form-control" value="<?= $edit_data['date_indispo'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Heure début</label>
                            <input type="time" name="heure_debut" class="form-control" value="<?= $edit_data['heure_debut'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Heure fin</label>
                            <input type="time" name="heure_fin" class="form-control" value="<?= $edit_data['heure_fin'] ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="save_edit" class="btn btn-save mt-3">Enregistrer</button>
                    <a href="dashboard.php" class="btn btn-secondary ms-2">Annuler</a>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="../assets/js/vendor/jquery.js"></script>
<script src="../assets/js/vendor/bootstrap.min.js"></script>
</body>
</html>