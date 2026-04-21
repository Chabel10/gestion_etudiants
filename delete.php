<?php
session_start();
require_once 'config/db.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT nom, prenom FROM etudiants WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $etudiant = $stmt->fetch();

    if ($etudiant) {
        $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $_SESSION['flash'] = "Étudiant supprimé.";
    }
}

header('Location: index.php');
exit;