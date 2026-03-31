<?php
/**
 * MP ESPACES VERTS — Traitement du formulaire de contact
 * ============================================================
 * CONFIGURATION : modifiez les variables ci-dessous.
 * Ce fichier doit être dans le même dossier que contact.html.
 * ============================================================
 */

// --- ⚙️ CONFIGURATION (à modifier) ---
$email_destinataire = "contact@mpespacesverts.fr"; // <-- Votre e-mail professionnel
$nom_site           = "MP Espaces Verts";
$email_expediteur   = "formulaire@mpespacesverts.fr"; // <-- Adresse liée à votre domaine IONOS

// --- SÉCURITÉ : on n'accepte que les requêtes POST ---
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// --- RÉCUPÉRATION ET NETTOYAGE DES DONNÉES ---
function nettoyer($valeur) {
    return htmlspecialchars(strip_tags(trim($valeur)), ENT_QUOTES, 'UTF-8');
}

$nom              = nettoyer($_POST["nom"] ?? "");
$prenom           = nettoyer($_POST["prenom"] ?? "");
$email_client     = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
$telephone        = nettoyer($_POST["telephone"] ?? "");
$adresse_chantier = nettoyer($_POST["adresse"] ?? "Non renseignée");
$type_prestation  = nettoyer($_POST["type_prestation"] ?? "Non renseigné");
$message          = nettoyer($_POST["message"] ?? "");
$rgpd_consent     = isset($_POST["rgpd"]) ? "Oui" : "Non";

// --- VALIDATION MINIMALE ---
if (empty($nom) || empty($email_client) || empty($telephone) || empty($message)) {
    echo "<script>
        alert('Certains champs obligatoires sont manquants. Merci de remplir le formulaire complètement.');
        window.history.back();
    </script>";
    exit;
}

if (!filter_var($email_client, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
        alert('L\\'adresse e-mail saisie ne semble pas valide. Merci de la vérifier.');
        window.history.back();
    </script>";
    exit;
}

// --- CONSTRUCTION DE L'E-MAIL ---
$sujet = "NOUVEAU DEVIS — {$type_prestation} — {$nom} {$prenom}";

$corps  = "Vous avez reçu une nouvelle demande de devis depuis votre site internet.\n\n";
$corps .= "==========================================================\n";
$corps .= "CLIENT\n";
$corps .= "==========================================================\n";
$corps .= "Nom & Prénom    : {$nom} {$prenom}\n";
$corps .= "E-mail          : {$email_client}\n";
$corps .= "Téléphone       : {$telephone}\n";
$corps .= "Adresse chantier: {$adresse_chantier}\n\n";
$corps .= "==========================================================\n";
$corps .= "DEMANDE\n";
$corps .= "==========================================================\n";
$corps .= "Type de prestation : {$type_prestation}\n\n";
$corps .= "Message :\n{$message}\n\n";
$corps .= "==========================================================\n";
$corps .= "Consentement RGPD  : {$rgpd_consent}\n";
$corps .= "Date & heure       : " . date("d/m/Y à H:i") . "\n";
$corps .= "==========================================================\n";
$corps .= "\nPour répondre à {$nom}, cliquez sur « Répondre » dans votre messagerie.\n";

// En-têtes e-mail
$headers  = "From: {$nom_site} <{$email_expediteur}>\r\n";
$headers .= "Reply-To: {$email_client}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

// --- ENVOI ---
if (mail($email_destinataire, $sujet, $corps, $headers)) {
    // Succès — redirection vers une page de confirmation simple
    echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Demande envoyée — MP Espaces Verts</title>
    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800&family=Playfair+Display:ital@1&display=swap' rel='stylesheet'>
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f0f0eb; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .box { background: white; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(0,0,0,0.12); padding: 3rem 2.5rem; text-align: center; max-width: 480px; width: 90%; }
        .icon { font-size: 3.5rem; margin-bottom: 1rem; }
        h1 { font-family: 'Playfair Display', serif; color: #1a3a2a; font-size: 1.8rem; margin-bottom: 0.5rem; font-style: italic; }
        p { color: #4a4a3f; line-height: 1.6; margin-bottom: 1.5rem; font-size: 0.92rem; }
        a { display: inline-block; background: #1a3a2a; color: white; text-decoration: none; padding: 0.8rem 2rem; border-radius: 100px; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
        small { display: block; margin-top: 0.5rem; color: #888; font-size: 0.78rem; }
    </style>
    <meta http-equiv='refresh' content='6;url=index.html'>
</head>
<body>
    <div class='box'>
        <div class='icon'>✅</div>
        <h1>Demande reçue !</h1>
        <p>Merci <strong>{$nom}</strong>, votre demande de devis a bien été transmise à Maxime MADELAINE. Nous vous contactons sous <strong>48h maximum</strong>.</p>
        <a href='index.html'>← Retour à l'accueil</a>
        <small>Redirection automatique dans quelques secondes…</small>
    </div>
</body>
</html>";
} else {
    // Erreur d'envoi
    echo "<script>
        alert('Une erreur technique est survenue lors de l\\'envoi. Merci de nous appeler directement au 02 37 82 43 27.');
        window.history.back();
    </script>";
}
?>
