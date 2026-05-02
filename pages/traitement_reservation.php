<?php
// traitement_reservation.php
// Ce fichier reçoit les données du formulaire de réservation et les enregistre en base de données

require_once 'config.php'; // On inclut la connexion à la BDD

// Vérifier que la requête vient bien d'un formulaire soumis (méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- RÉCUPÉRATION ET NETTOYAGE DES DONNÉES ---
    // La fonction trim() supprime les espaces en début/fin
    // htmlspecialchars() protège contre les attaques XSS (injection de code HTML malveillant)
    
    $destination   = htmlspecialchars(trim($_POST['destination'] ?? ''));
    $date_depart   = trim($_POST['departDate'] ?? '');
    $date_retour   = trim($_POST['returnDate'] ?? '');
    $nb_passagers  = intval($_POST['passengers'] ?? 1); // intval() force le type entier
    $type_voyage   = htmlspecialchars(trim($_POST['travelType'] ?? ''));
    $prenom        = htmlspecialchars(trim($_POST['firstName'] ?? ''));
    $nom           = htmlspecialchars(trim($_POST['lastName'] ?? ''));
    $email         = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $telephone     = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $adresse       = htmlspecialchars(trim($_POST['address'] ?? ''));
    $remarques     = htmlspecialchars(trim($_POST['remarks'] ?? ''));

    // --- VALIDATION DES DONNÉES ---
    $erreurs = [];

    if (empty($destination)) {
        $erreurs[] = "La destination est obligatoire.";
    }
    if (empty($date_depart) || empty($date_retour)) {
        $erreurs[] = "Les dates sont obligatoires.";
    }
    if (!empty($date_depart) && !empty($date_retour)) {
        if (strtotime($date_retour) <= strtotime($date_depart)) {
            $erreurs[] = "La date de retour doit être après la date de départ.";
        }
        if (strtotime($date_depart) < strtotime('today')) {
            $erreurs[] = "La date de départ ne peut pas être dans le passé.";
        }
    }
    if (empty($prenom) || empty($nom)) {
        $erreurs[] = "Le prénom et le nom sont obligatoires.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if (empty($telephone)) {
        $erreurs[] = "Le téléphone est obligatoire.";
    }

    // S'il y a des erreurs, on les retourne en JSON
    if (!empty($erreurs)) {
        header('Content-Type: application/json');
        echo json_encode(['succes' => false, 'erreurs' => $erreurs]);
        exit;
    }

    // --- INSERTION EN BASE DE DONNÉES ---
    // On utilise une "requête préparée" pour éviter les injections SQL (attaques de sécurité)
    // Les "?" sont des paramètres qui seront remplacés de façon sécurisée
    $client_id_resa = $_SESSION['client_id'] ?? null;
    $sql = "INSERT INTO reservations 
            (destination, date_depart, date_retour, nb_passagers, type_voyage, 
             prenom, nom, email, telephone, adresse, remarques, client_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $connexion->prepare($sql);

    // "sssisssssss" = types des paramètres : s=string (texte), i=integer (entier)
    $stmt->bind_param(
        "sssisssssss",
        $destination, $date_depart, $date_retour, $nb_passagers, $type_voyage,
        $prenom, $nom, $email, $telephone, $adresse, $remarques, $client_id_resa
    );

    if ($stmt->execute()) {
        $id_reservation = $connexion->insert_id; // Récupérer l'ID de la réservation créée
        
        // Réponse de succès
        header('Content-Type: application/json');
        echo json_encode([
            'succes' => true,
            'message' => "Réservation confirmée ! Numéro : #" . $id_reservation,
            'id' => $id_reservation
        ]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['succes' => false, 'erreurs' => ["Erreur serveur. Veuillez réessayer."]]);
    }

    $stmt->close();
    $connexion->close();

} else {
    // Si quelqu'un accède directement au fichier sans soumettre de formulaire
    header('Location: reservation.php');
    exit;
}
?>