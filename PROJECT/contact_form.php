<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone_number']);
    $message = sanitizeInput($_POST['message']);

    // Validation des données
    $errors = [];
    
    if (empty($full_name)) {
        $errors[] = "Le nom complet est requis";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Une adresse email valide est requise";
    }
    
    if (empty($phone)) {
        $errors[] = "Le numéro de téléphone est requis";
    }
    
    if (empty($message)) {
        $errors[] = "Le message est requis";
    }

    // Si pas d'erreurs, insertion en base
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("INSERT INTO contacts (full_name, email, phone, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $phone, $message]);
            
            // Redirection avec message de succès
            header('Location: contact.html?status=success');
            exit;
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'enregistrement: " . $e->getMessage();
        }
    }
    
    // Si erreurs, redirection avec les erreurs
    if (!empty($errors)) {
        $errorString = implode('|', $errors);
        header('Location: contact.html?status=error&errors=' . urlencode($errorString));
        exit;
    }
} else {
    header('Location: contact.html');
    exit;
}