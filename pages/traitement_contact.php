<?php
// traitement_contact.php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom     = htmlspecialchars(trim($_POST['contactName'] ?? ''));
    $email   = filter_var(trim($_POST['contactEmail'] ?? ''), FILTER_SANITIZE_EMAIL);
    $sujet   = htmlspecialchars(trim($_POST['contactSubject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['contactMessage'] ?? ''));

    // Validation
    $erreurs = [];
    if (empty($nom))    $erreurs[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "Email invalide.";
    if (empty($sujet))  $erreurs[] = "Le sujet est obligatoire.";
    if (empty($message)) $erreurs[] = "Le message est obligatoire.";

    if (!empty($erreurs)) {
        header('Content-Type: application/json');
        echo json_encode(['succes' => false, 'erreurs' => $erreurs]);
        exit;
    }

    $sql = "INSERT INTO contacts (nom, email, sujet, message) VALUES (?, ?, ?, ?)";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param("ssss", $nom, $email, $sujet, $message);

    if ($stmt->execute()) {
        header('Content-Type: application/json');
        echo json_encode([
            'succes' => true,
            'message' => "Merci $nom ! Votre message a été envoyé. Nous répondrons dans 24h."
        ]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['succes' => false, 'erreurs' => ["Erreur serveur."]]);
    }

    $stmt->close();
    $connexion->close();
}
?>