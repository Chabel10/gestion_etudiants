<?php
// ──────────────────────────────────────────
//  update.php — Modifier un étudiant
// ──────────────────────────────────────────
session_start();
require_once 'config/db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// ── Récupérer l'étudiant ────────────────────
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = :id');
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: index.php');
    exit;
}

// ── Traitement du POST (mise à jour) ────────
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom']       ?? '');
    $prenom    = trim($_POST['prenom']    ?? '');
    $filiereId = (int) ($_POST['filiere_id'] ?? 0);

    $errors = [];
    if ($nom === '')      $errors[] = 'Le nom est obligatoire.';
    if ($prenom === '')   $errors[] = 'Le prénom est obligatoire.';
    if ($filiereId <= 0)  $errors[] = 'Veuillez choisir une filière.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE etudiants
             SET nom = :nom, prenom = :prenom, filiere_id = :filiere_id
             WHERE id = :id'
        );
        $stmt->execute([
            ':nom'        => $nom,
            ':prenom'     => $prenom,
            ':filiere_id' => $filiereId,
            ':id'         => $id,
        ]);
        $_SESSION['flash'] = "Étudiant « $prenom $nom » mis à jour avec succès !";
        header('Location: index.php');
        exit;
    } else {
        $error = implode(' / ', $errors);
        // Pré-remplir avec les valeurs soumises
        $etudiant['nom']       = $nom;
        $etudiant['prenom']    = $prenom;
        $etudiant['filiere_id'] = $filiereId;
    }
}

// ── Filières ────────────────────────────────
$filieres = $pdo->query('SELECT * FROM filieres ORDER BY nom')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier l'étudiant — Gestion Étudiants</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
  <a class="nav-brand" href="index.php">
    ◈ <span>gestion</span>_etudiants
  </a>
  <div class="nav-links">
    <a href="index.php">← Retour</a>
  </div>
</nav>

<div class="container">

  <div class="page-header">
    <div class="tag">édition</div>
    <h1>Modifier l'étudiant</h1>
    <p>Modifie les informations et enregistre les changements.</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div style="max-width:480px;">
    <div class="card">
      <div class="card-title">Informations</div>

      <form id="form-edit" method="POST" novalidate>

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom"
                 value="<?= htmlspecialchars($etudiant['nom']) ?>">
          <span class="error-msg"></span>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom"
                 value="<?= htmlspecialchars($etudiant['prenom']) ?>">
          <span class="error-msg"></span>
        </div>

        <div class="form-group">
          <label for="filiere_id">Filière</label>
          <div class="select-wrap">
            <select id="filiere_id" name="filiere_id">
              <option value="">— Choisir une filière —</option>
              <?php foreach ($filieres as $f): ?>
                <option value="<?= $f['id'] ?>"
                  <?= $f['id'] == $etudiant['filiere_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($f['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">✓ Enregistrer</button>
          <a href="index.php" class="btn btn-secondary">Annuler</a>
        </div>

      </form>
    </div>
  </div>

</div>

<script src="assets/js/script.js"></script>
</body>
</html>
