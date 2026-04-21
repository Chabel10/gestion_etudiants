<?php
// ──────────────────────────────────────────
//  traitement.php — Insertion d'un étudiant
// ──────────────────────────────────────────
session_start();
require_once 'config/db.php';

// Accepter uniquement les POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Récupérer & nettoyer
$nom       = trim($_POST['nom']       ?? '');
$prenom    = trim($_POST['prenom']    ?? '');
$filiereId = (int) ($_POST['filiere_id'] ?? 0);

// Validation serveur (sécurité en plus du JS)
$errors = [];
if ($nom === '')     $errors[] = 'Le nom est obligatoire.';
if ($prenom === '')  $errors[] = 'Le prénom est obligatoire.';
if ($filiereId <= 0) $errors[] = 'Veuillez choisir une filière.';

if (!empty($errors)) {
    // En cas d'erreur on redirige avec un message
    $_SESSION['flash'] = '❌ ' . implode(' / ', $errors);
    header('Location: index.php');
    exit;
}

// Insertion sécurisée (requête préparée)
$stmt = $pdo->prepare(
    'INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (:nom, :prenom, :filiere_id)'
);
$stmt->execute([
    ':nom'       => $nom,
    ':prenom'    => $prenom,
    ':filiere_id' => $filiereId,
]);

$_SESSION['flash'] = "Étudiant « $prenom $nom » ajouté avec succès !";
header('Location: index.php');
exit;
