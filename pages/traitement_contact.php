<?php
// ============================================================
// traitement_contact.php — Enregistrer un message de contact (PDO)
// ============================================================

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// ── 1. RÉCUPÉRATION ────────────────────────────────────────────
$nom     = htmlspecialchars(trim($_POST['contactName']    ?? ''));
$email   = filter_var(trim($_POST['contactEmail']  ?? ''), FILTER_SANITIZE_EMAIL);
$sujet   = htmlspecialchars(trim($_POST['contactSubject'] ?? ''));
$message = htmlspecialchars(trim($_POST['contactMessage'] ?? ''));

// ── 2. VALIDATION ──────────────────────────────────────────────
$erreurs = [];

if (empty($nom))
    $erreurs[] = "Le nom est obligatoire.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $erreurs[] = "L'adresse email est invalide.";
if (empty($sujet))
    $erreurs[] = "Le sujet est obligatoire.";
if (empty($message))
    $erreurs[] = "Le message est obligatoire.";

if (!empty($erreurs)) {
    header('Content-Type: application/json');
    echo json_encode(['succes' => false, 'erreurs' => $erreurs]);
    exit;
}

// ── 3. INSERTION PDO ───────────────────────────────────────────
try {
    $stmt = $pdo->prepare(
        "INSERT INTO contacts (nom, email, sujet, message)
         VALUES (:nom, :email, :sujet, :message)"
    );

    $stmt->execute([
        ':nom'     => $nom,
        ':email'   => $email,
        ':sujet'   => $sujet,
        ':message' => $message,
    ]);

    header('Content-Type: application/json');
    echo json_encode([
        'succes'  => true,
        'message' => "Merci $nom ! Votre message a été envoyé. Nous répondrons dans les 24 heures.",
    ]);

} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'succes'  => false,
        'erreurs' => ["Erreur serveur : " . $e->getMessage()]
    ]);
}
?>