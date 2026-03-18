<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Candidature</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #efe8e8;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            position: relative;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
            button, .btn-home {
                width: 100%;
                padding: 12px;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 16px;
                transition: background-color 0.3s;
                text-decoration: none;
                display: inline-block;
                text-align: center;
            }
            button:hover, .btn-home:hover {
                background-color: #0056b3;
        }
        .btn-home {
            background-color: #6c757d;
            margin-top: 10px;
        }
        .btn-home:hover {
            background-color: #5a6268;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            margin-bottom: 0;
            cursor: pointer;
        }
        .radio-group input[type="radio"] {
            margin-right: 5px;
        }
        /* ===== FIX ALIGNEMENT RADIO MONSIEUR / MADAME ===== */
.radio-group {
    display: flex;
    align-items: center;
    gap: 25px;
    margin-bottom: 15px;
}

.radio-group label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: normal;
    cursor: pointer;
}

/* empêcher les radios de prendre toute la largeur */
.radio-group input[type="radio"] {
    width: auto;
    margin: 0;
}

/* Mobile */
@media (max-width: 480px) {

    .radio-group {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    body {
        padding: 0;
    }

    .form-container {
        width: 100vw;
        max-width: 100vw;
        border-radius: 0;
        box-shadow: none;
    }

}
button,
.btn-home {
    box-sizing: border-box;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}



    </style>
</head>
<body>
    <div class="form-container">
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="success-message">Votre candidature a été envoyée avec succès !</div>
        <?php endif; ?>

        <h2>Formulaire de candidature</h2>

        <form action="send_mail.php" method="POST">
            <!-- Civilité -->
            <label>Civilité* :</label>
            <div class="radio-group">
                <label><input type="radio" name="civilite" value="Monsieur" required> Monsieur</label>
                <label><input type="radio" name="civilite" value="Madame" required> Madame</label>
            </div>

            <!-- Nom -->
            <label>Nom* :</label>
            <input type="text" name="nom" required>

            <!-- Email -->
            <label>E-mail* :</label>
            <input type="email" name="email" required>

            <!-- Téléphone -->
            <label>Numéro de téléphone :</label>
            <input type="tel" name="telephone">

            <!-- Code postal -->
            <label>Code postal* :</label>
            <input type="text" name="code_postal" required>

            <!-- Objet / Formation -->
            <label>Objet* :</label>
            <select name="objet" required>
                <option value="">—Please choose an option—</option>

                <!-- FORMATIONS INCENDIE -->
                <optgroup label="FORMATIONS INCENDIE (19)">
                    <option value="SSIAP 1 Initiale">SSIAP 1 Initiale</option>
                    <option value="SSIAP 2 Initiale">SSIAP 2 Initiale</option>
                    <option value="SSIAP 3 Initiale">SSIAP 3 Initiale</option>
                    <option value="Recyclage SSIAP 1">Recyclage SSIAP 1</option>
                    <option value="Recyclage SSIAP 2">Recyclage SSIAP 2</option>
                    <option value="Recyclage SSIAP 3">Recyclage SSIAP 3</option>
                    <option value="Remise à niveau SSIAP 1">Remise à niveau SSIAP 1</option>
                    <option value="Remise à niveau SSIAP 2">Remise à niveau SSIAP 2</option>
                    <option value="Remise à niveau SSIAP 3">Remise à niveau SSIAP 3</option>
                    <option value="Équipier de Première Intervention">Équipier de Première Intervention</option>
                    <option value="Équipier de Seconde Intervention">Équipier de Seconde Intervention</option>
                    <option value="Incendie Extincteur & Évacuation">Incendie Extincteur & Évacuation</option>
                    <option value="Manipulation Extincteur">Manipulation Extincteur</option>
                    <option value="Evacuation Guide-file & Serre-file">Evacuation Guide-file & Serre-file</option>
                    <option value="ARI (Appareil Respiratoire Isolant)">ARI (Appareil Respiratoire Isolant)</option>
                    <option value="Formation Incendie Crèches">Formation Incendie Crèches</option>
                    <option value="Formation Incendie Hôtels & Internats">Formation Incendie Hôtels & Internats</option>
                    <option value="Formation Incendie Centre Commercial">Formation Incendie Centre Commercial</option>
                    <option value="Formation SSI (Système de Sécurité Incendie)">Formation SSI (Système de Sécurité Incendie)</option>
                    <option value="Formation Incendie ERP Type J et U/ EHPAD">Formation Incendie ERP Type J et U/ EHPAD</option>
                </optgroup>

                <!-- FORMATIONS SÛRETÉ / SECURITÉ -->
                <optgroup label="FORMATIONS SÛRETÉ / SECURITÉ (3)">
                    <option value="TFP APS">TFP APS</option>
                    <option value="MAC APS">MAC APS</option>
                    <option value="Fouille visuelle de sécurité du public et usage du détecteur de métaux">Fouille visuelle de sécurité du public et usage du détecteur de métaux</option>
                </optgroup>

                <!-- FORMATIONS PREVENTION PROFESSIONNELLE -->
                <optgroup label="FORMATIONS PREVENTION PROFESSIONNELLE (20)">
                    <option value="Document unique DUERP / DUER">Document unique DUERP / DUER</option>
                    <option value="Qualité de vie au travail">Qualité de vie au travail</option>
                    <option value="Sensibilisation Risque Amiante">Sensibilisation Risque Amiante</option>
                    <option value="RPS Risques Psychosociaux">RPS Risques Psychosociaux</option>
                    <option value="Gestes & Postures Travail sur Ecran">Gestes & Postures Travail sur Ecran</option>
                    <option value="Gestes & Postures Restauration et Cuisine">Gestes & Postures Restauration et Cuisine</option>
                    <option value="Gestes & Postures Personnel de Nettoyage">Gestes & Postures Personnel de Nettoyage</option>
                    <option value="Gestes & Postures Hôtellerie">Gestes & Postures Hôtellerie</option>
                    <option value="Gestes & Postures Etablissement de soins EHPAD">Gestes & Postures Etablissement de soins EHPAD</option>
                    <option value="Gestes & Postures Crèches">Gestes & Postures Crèches</option>
                    <option value="Sensibilisation alerte à la bombe avec exercice d'évacuation évènementiel">Sensibilisation alerte à la bombe avec exercice d'évacuation évènementiel</option>
                    <option value="Gestion des mouvements de foule évènementiel">Gestion des mouvements de foule évènementiel</option>
                    <option value="Prévenir et résoudre les conflits">Prévenir et résoudre les conflits</option>
                    <option value="Gestion des situations d'urgence crèche">Gestion des situations d'urgence crèche</option>
                    <option value="PPMS Plan Particulier Mise en Sûreté">PPMS Plan Particulier Mise en Sûreté</option>
                    <option value="Prévention et gestion des attentats et du risque terroriste">Prévention et gestion des attentats et du risque terroriste</option>
                    <option value="Prévention de la menace attentat pour le secteur hospitalier et médico-social">Prévention de la menace attentat pour le secteur hospitalier et médico-social</option>
                    <option value="Prévention de la menace attentat pour le secteur évènementiel">Prévention de la menace attentat pour le secteur évènementiel</option>
                    <option value="Sureté dans les écoles, collèges et lycées">Sureté dans les écoles, collèges et lycées</option>
                </optgroup>

                <!-- FORMATIONS SECOURISME -->
                <optgroup label="FORMATIONS SECOURISME (5)">
                    <option value="MAC SST">MAC SST</option>
                    <option value="Secourisme Petite Enfance">Secourisme Petite Enfance</option>
                    <option value="PSC Premier Secours Citoyen">PSC Premier Secours Citoyen</option>
                    <option value="Initiation à l'utilisation du DAE">Initiation à l'utilisation du Défibrillateur Automatisé Externe</option>
                    <option value="Secours tactique d'urgence">Secours tactique d'urgence</option>
                </optgroup>

                <!-- FORMATIONS ERGONOMIQUES POSTURES -->
                <optgroup label="FORMATIONS ERGONOMIQUES POSTURES (6)">
                    <option value="Gestes & Postures Conduite">Gestes & Postures Conduite</option>
                    <option value="Gestes & Postures Préparateur de Commande">Gestes & Postures Préparateur de Commande</option>
                    <option value="TMS Prévention des troubles Musculosqueletiques">TMS Prévention des troubles Musculosqueletiques</option>
                    <option value="PRAP PE petite enfance">PRAP PE petite enfance</option>
                    <option value="PRAPE IBC Industrie Bâtiment Commerce">PRAPE IBC Industrie Bâtiment Commerce</option>
                    <option value="PRAP 2S Sanitaire et Social">PRAP 2S Sanitaire et Social</option>
                </optgroup>

                <!-- FORMATIONS HABILITATION ÉLECTRIQUE -->
                <optgroup label="FORMATIONS HABILITATION ÉLECTRIQUE (4)">
                    <option value="HO BO HOv">HO BO HOv</option>
                    <option value="BS/BE Manoeuvre">BS/BE Manoeuvre</option>
                    <option value="Recyclage HO BO HOv">Recyclage HO BO HOv</option>
                    <option value="Recyclage BS/BE Manoeuvre">Recyclage BS/BE Manoeuvre</option>
                </optgroup>

                <!-- FORMATIONS RISQUES CHIMIQUES -->
                <optgroup label="FORMATIONS RISQUES CHIMIQUES (2)">
                    <option value="Risques Chimiques Niv 1">Risques Chimiques Niv 1</option>
                    <option value="Risques Chimiques Niv 2">Risques Chimiques Niv 2</option>
                </optgroup>

                <!-- FORMATIONS CONDUITE -->
                <optgroup label="FORMATIONS CONDUITE (2)">
                    <option value="Transpalette">Transpalette</option>
                    <option value="Chariot Elevateur">Chariot Elevateur</option>
                </optgroup>
            </select>

            <!-- Nouveau champ : Message -->
            <label>Message :</label>
            <textarea name="message" rows="5" placeholder="Écrivez votre message ici..."></textarea>

                       <!-- Bouton Envoyer -->
             <div style="display:none;">
    <label>Website</label>
    <input type="text" name="website">
</div>

<!-- Timer anti-bot -->
<input type="hidden" name="form_time" value="<?php echo time(); ?>">
            <button type="submit">Envoyer</button>
        </form>

        <!-- Bouton Retour à l'accueil -->
<a href="/" class="btn-home">Retour à l'accueil</a>
</body>
</html>