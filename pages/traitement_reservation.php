<?php

// traitement_reservation.php — Enregistrer une réservation 


require_once 'config.php';

// Bloquer l'accès direct (sans formulaire)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reservation.php');
    exit;
}

// RÉCUPÉRATION ET NETTOYAGE DES DONNÉES 
$destination  = htmlspecialchars(trim($_POST['destination']  ?? ''));
$date_depart  = trim($_POST['departDate']  ?? '');
$date_retour  = trim($_POST['returnDate']  ?? '');
$nb_passagers = intval($_POST['passengers'] ?? 1);
$type_voyage  = htmlspecialchars(trim($_POST['travelType']   ?? ''));
$prenom       = htmlspecialchars(trim($_POST['firstName']    ?? ''));
$nom          = htmlspecialchars(trim($_POST['lastName']     ?? ''));
$email        = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$telephone    = htmlspecialchars(trim($_POST['phone']        ?? ''));
$adresse      = htmlspecialchars(trim($_POST['address']      ?? ''));
$remarques    = htmlspecialchars(trim($_POST['remarks']      ?? ''));

// VALIDATION 
$erreurs = [];

if (empty($destination))
    $erreurs[] = "La destination est obligatoire.";
if (empty($date_depart))
    $erreurs[] = "La date de départ est obligatoire.";
if (empty($date_retour))
    $erreurs[] = "La date de retour est obligatoire.";
if (!empty($date_depart) && !empty($date_retour)) {
    if (strtotime($date_retour) <= strtotime($date_depart))
        $erreurs[] = "La date de retour doit être après la date de départ.";
    if (strtotime($date_depart) < strtotime('today'))
        $erreurs[] = "La date de départ ne peut pas être dans le passé.";
}
if (empty($prenom))
    $erreurs[] = "Le prénom est obligatoire.";
if (empty($nom))
    $erreurs[] = "Le nom est obligatoire.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $erreurs[] = "L'adresse email est invalide.";
if (empty($telephone))
    $erreurs[] = "Le numéro de téléphone est obligatoire.";

// Si erreurs → répondre en JSON
if (!empty($erreurs)) {
    header('Content-Type: application/json');
    echo json_encode(['succes' => false, 'erreurs' => $erreurs]);
    exit;
}

// INSERTION PDO 
//PDO = PHP Data Objects, c'est la façon moderne de parler à une base de données en PHP
try {
    $sql = "INSERT INTO reservations
                (destination, date_depart, date_retour, nb_passagers, type_voyage,
                 prenom, nom, email, telephone, adresse, remarques)
            VALUES
                (:destination, :date_depart, :date_retour, :nb_passagers, :type_voyage,
                 :prenom, :nom, :email, :telephone, :adresse, :remarques)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':destination'  => $destination,
        ':date_depart'  => $date_depart,
        ':date_retour'  => $date_retour,
        ':nb_passagers' => $nb_passagers,
        ':type_voyage'  => $type_voyage,
        ':prenom'       => $prenom,
        ':nom'          => $nom,
        ':email'        => $email,
        ':telephone'    => $telephone,
        ':adresse'      => $adresse,
        ':remarques'    => $remarques,
    ]);

    $id = $pdo->lastInsertId(); // Récupérer l'ID de la ligne insérée

    header('Content-Type: application/json');
    echo json_encode([
        'succes'  => true,
        'message' => "Réservation enregistrée avec succès ! Référence : #$id",
        'id'      => $id,
    ]);

} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'succes'  => false,
        'erreurs' => ["Erreur serveur : " . $e->getMessage()]
    ]);
}
?>