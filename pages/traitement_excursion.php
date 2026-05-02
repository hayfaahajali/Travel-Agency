<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom           = htmlspecialchars(trim($_POST['nomClient'] ?? ''));
    $email         = filter_var(trim($_POST['emailClient'] ?? ''), FILTER_SANITIZE_EMAIL);
    $telephone     = htmlspecialchars(trim($_POST['telephoneClient'] ?? ''));
    $hotel         = htmlspecialchars(trim($_POST['hotel'] ?? ''));
    $date_arrivee  = trim($_POST['dateArrivee'] ?? '');
    $date_depart   = trim($_POST['dateDepart'] ?? '');
    $nb_personnes  = intval($_POST['nombrePersonnes'] ?? 1);
    $type_vehicule = htmlspecialchars(trim($_POST['typeVehicule'] ?? ''));
    $details       = htmlspecialchars(trim($_POST['detailsExcursion'] ?? ''));
    $demandes      = htmlspecialchars(trim($_POST['demandes'] ?? ''));

    $sql = "INSERT INTO excursions 
            (nom_client, email, telephone, hotel, date_arrivee, date_depart, 
             nb_personnes, type_vehicule, details, demandes_speciales) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param("ssssssisss", 
        $nom, $email, $telephone, $hotel, 
        $date_arrivee, $date_depart, $nb_personnes, 
        $type_vehicule, $details, $demandes
    );

    if ($stmt->execute()) {
        header('Content-Type: application/json');
        echo json_encode(['succes' => true, 'message' => "Demande envoyée ! Réponse sous 2h."]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['succes' => false, 'erreurs' => ["Erreur serveur."]]);
    }

    $stmt->close();
    $connexion->close();
}
?>