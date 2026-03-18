<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Prendre un rendez-vous | SAFE'EVENTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
            padding: 40px 15px;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .alert {
            margin-top: 20px;
        }
        .loader {
            display: none;
            color: #007bff;
            font-size: 0.9em;
            margin-top: 5px;
        }
        .btn-back-home {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #6c757d;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-back-home:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>📅 Prendre un rendez-vous</h2>

    <form id="rdvForm">
        <div class="mb-3">
            <label class="form-label">Type de rendez-vous *</label>
            <select name="type_personne" class="form-control" required>
                <option value="">— Sélectionnez —</option>
                <option value="administration">Administration</option>
                <option value="gerante">Gérante</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date du rendez-vous *</label>
            <input type="date" name="date_rdv" class="form-control" min="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Heure du rendez-vous *</label>
            <select name="heure_rdv" class="form-control" required disabled>
                <option value="">— Sélectionnez une date d’abord —</option>
            </select>
            <div class="loader" id="loader">Chargement des créneaux...</div>
        </div>

        <hr class="my-4">

        <div class="mb-3">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="tel" name="telephone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Code postal *</label>
            <input type="text" name="code_postal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Objet du rendez-vous *</label>
            <input type="text" name="objet" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100" id="submitBtn">
            Réserver votre rendez-vous
        </button>

        <!-- ✅ BOUTON RETOUR À L'ACCUEIL -->
        <a href="/safeevents/index-2.html" class="btn-back-home">
            ← Retour à l'accueil
        </a>
    </form>

    <div id="result"></div>
</div>

<script src="assets/js/vendor/jquery.js"></script>
<script>
document.getElementById('rdvForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = "Envoi en cours...";

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    fetch('api/reserver_rdv.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => {
        if (!res.ok) throw new Error('Erreur serveur');
        return res.json();
    })
    .then(res => {
        const resultDiv = document.getElementById('result');
        if (res.success) {
            resultDiv.innerHTML = `<div class="alert alert-success">${res.message}</div>`;
            // Réinitialiser après 3 secondes
            setTimeout(() => {
                document.getElementById('rdvForm').reset();
                document.querySelector('[name="heure_rdv"]').innerHTML = '<option>— Sélectionnez une date —</option>';
                document.querySelector('[name="heure_rdv"]').disabled = true;
            }, 3000);
        } else {
            resultDiv.innerHTML = `<div class="alert alert-danger">${res.message || 'Erreur inconnue'}</div>`;
        }
    })
    .catch(err => {
        console.error("Erreur:", err);
        document.getElementById('result').innerHTML = 
            `<div class="alert alert-danger">Erreur : impossible de contacter le serveur.</div>`;
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = "Réserver votre rendez-vous";
    });
});

// Charger les créneaux quand type ou date change
const typeSelect = document.querySelector('[name="type_personne"]');
const dateInput = document.querySelector('[name="date_rdv"]');
const heureSelect = document.querySelector('[name="heure_rdv"]');
const loader = document.getElementById('loader');

function loadCreneaux() {
    const type = typeSelect.value;
    const date = dateInput.value;

    if (!type || !date) {
        heureSelect.innerHTML = '<option>— Sélectionnez type et date —</option>';
        heureSelect.disabled = true;
        return;
    }

    heureSelect.disabled = true;
    loader.style.display = 'block';

    fetch(`api/disponibilites.php?type=${type}&date=${date}`)
        .then(res => res.json())
        .then(data => {
            heureSelect.innerHTML = '';
            if (data.creneaux && data.creneaux.length > 0) {
                data.creneaux.forEach(h => {
                    const opt = document.createElement('option');
                    opt.value = h;
                    opt.textContent = h;
                    heureSelect.appendChild(opt);
                });
                heureSelect.disabled = false;
            } else {
                heureSelect.innerHTML = '<option>Aucun créneau disponible</option>';
                heureSelect.disabled = true;
            }
            loader.style.display = 'none';
        })
        .catch(() => {
            heureSelect.innerHTML = '<option>Erreur de chargement</option>';
            loader.style.display = 'none';
        });
}

typeSelect.addEventListener('change', loadCreneaux);
dateInput.addEventListener('change', loadCreneaux);
</script>

</body>
</html>