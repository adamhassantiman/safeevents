<?php
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    // 🔑 Mot de passe hashé (à générer une fois)
    // Exemple : password_hash("monmotdepasse", PASSWORD_DEFAULT)
    $correct_hash = '$2y$10$ve6dMNvsE81wJCNumeCqG.c6YdQtJzaaSrufb1PCHUhGom2rgsirW'; // 👈 Remplace par ton vrai hash

    if ($user === 'admin' && password_verify($pass, $correct_hash)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = 'Administrateur';
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Admin - Connexion | SAFE'EVENTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/vendor/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 30px;
        }
        .logo-admin {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo-admin img {
            width: 80px;
            height: 80px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 16px;
        }
        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }
        .alert {
            margin-top: 15px;
            padding: 10px 15px;
            border-radius: 8px;
        }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo-admin">
        <img src="../assets/images/logo/logo.png" alt="SAFE'EVENTS">
        <h3 class="mt-3">Espace Administrateur</h3>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Nom d'utilisateur" required autofocus>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>

    <p class="text-center mt-4 text-muted small">
        © <?= date('Y') ?> SAFE'EVENTS — Accès réservé au personnel autorisé
    </p>
</div>

<script src="../assets/js/vendor/jquery.js"></script>
<script src="../assets/js/vendor/bootstrap.min.js"></script>
</body>
</html>