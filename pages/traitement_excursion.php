<?php
// ============================================================
// traitement_excursion.php — Enregistrer une demande d'excursion (PDO)
// ============================================================

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: location.php');
    exit;
}

// ── 1. RÉCUPÉRATION ────────────────────────────────────────────
$nom           = htmlspecialchars(trim($_POST['nomClient']        ?? ''));
$email         = filter_var(trim($_POST['emailClient']    ?? ''), FILTER_SANITIZE_EMAIL);
$telephone     = htmlspecialchars(trim($_POST['telephoneClient']  ?? ''));
$hotel         = htmlspecialchars(trim($_POST['hotel']            ?? ''));
$date_arrivee  = trim($_POST['dateArrivee']  ?? '');
$date_depart   = trim($_POST['dateDepart']   ?? '');
$nb_personnes  = intval($_POST['nombrePersonnes'] ?? 1);
$type_vehicule = htmlspecialchars(trim($_POST['typeVehicule']     ?? ''));
$details       = htmlspecialchars(trim($_POST['detailsExcursion'] ?? ''));
$demandes      = htmlspecialchars(trim($_POST['demandes']         ?? ''));

// ── 2. VALIDATION ──────────────────────────────────────────────
$erreurs = [];

if (empty($nom))
    $erreurs[] = "Le nom est obligatoire.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $erreurs[] = "L'adresse email est invalide.";
if (empty($telephone))
    $erreurs[] = "Le téléphone est obligatoire.";
if (!empty($date_arrivee) && !empty($date_depart)) {
    if (strtotime($date_depart) <= strtotime($date_arrivee))
        $erreurs[] = "La date de départ doit être après la date d'arrivée.";
}

if (!empty($erreurs)) {
    header('Content-Type: application/json');
    echo json_encode(['succes' => false, 'erreurs' => $erreurs]);
    exit;
}

// ── 3. INSERTION PDO ───────────────────────────────────────────
try {
    $stmt = $pdo->prepare(
        "INSERT INTO excursions
             (nom_client, email, telephone, hotel,
              date_arrivee, date_depart, nb_personnes,
              type_vehicule, details, demandes_speciales)
         VALUES
             (:nom, :email, :telephone, :hotel,
              :date_arrivee, :date_depart, :nb_personnes,
              :type_vehicule, :details, :demandes)"
    );

    $stmt->execute([
        ':nom'           => $nom,
        ':email'         => $email,
        ':telephone'     => $telephone,
        ':hotel'         => $hotel,
        ':date_arrivee'  => $date_arrivee  ?: null, // null si vide
        ':date_depart'   => $date_depart   ?: null,
        ':nb_personnes'  => $nb_personnes,
        ':type_vehicule' => $type_vehicule,
        ':details'       => $details,
        ':demandes'      => $demandes,
    ]);

    header('Content-Type: application/json');
    echo json_encode([
        'succes'  => true,
        'message' => "Demande envoyée ! Notre équipe vous contactera dans les 2 heures.",
    ]);

} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'succes'  => false,
        'erreurs' => ["Erreur serveur : " . $e->getMessage()]
    ]);
}
?>