<?php
// ──────────────────────────────────────────
//  index.php — Accueil : formulaire + liste
// ──────────────────────────────────────────
session_start();

require_once 'config/db.php';

// ── Flash message (après redirect) ─────────

$flash = '';
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
   unset($_SESSION['flash']);
}

// ── Récupérer les filières pour la liste déroulante
$filieres = $pdo->query('SELECT * FROM filieres ORDER BY nom')->fetchAll();

// ── Récupérer les étudiants (jointure) ─────
$etudiants = $pdo->query(
    'SELECT e.id, e.nom, e.prenom, f.nom AS filiere
     FROM etudiants e
     JOIN filieres f ON e.filiere_id = f.id
     ORDER BY e.nom, e.prenom'
)->fetchAll();

// ── Stats ───────────────────────────────────
$nbEtudiants = count($etudiants);
$nbFilieres  = count($filieres);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion Étudiants</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
  <a class="nav-brand" href="index.php">
    ◈ <span>gestion</span>_etudiants
  </a>
  <div class="nav-links">
    <a href="index.php">Accueil</a>
  </div>
</nav>

<div class="container">

  <div class="page-header">
    <div class="tag">v1.0.0</div>
    <h1>Gestion des Étudiants</h1>
    <p>Ajouter, modifier et supprimer des étudiants depuis cette interface.</p>
  </div>

  <!-- Flash -->
  <?php if ($flash): ?>
    <div class="alert alert-success">✓ <?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-label">Étudiants</div>
      <div class="stat-value"><?= $nbEtudiants ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Filières</div>
      <div class="stat-value"><?= $nbFilieres ?></div>
    </div>
  </div>

  <div class="layout-split">

    <!-- ── FORMULAIRE D'AJOUT ────────────── -->
    <div class="card" style="position:sticky;top:80px;">
      <div class="card-title">Nouvel étudiant</div>

      <form id="form-add" method="POST" action="traitement.php" novalidate>

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom"
                 placeholder="Ex : Adjovi"
                 value="<?= htmlspecialchars($_GET['nom'] ?? '') ?>">
          <span class="error-msg"></span>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom"
                 placeholder="Ex : Koffi"
                 value="<?= htmlspecialchars($_GET['prenom'] ?? '') ?>">
          <span class="error-msg"></span>
        </div>

        <div class="form-group">
          <label for="filiere_id">Filière</label>
          <div class="select-wrap">
            <select id="filiere_id" name="filiere_id">
              <option value="">— Choisir une filière —</option>
              <?php foreach ($filieres as $f): ?>
                <option value="<?= $f['id'] ?>">
                  <?= htmlspecialchars($f['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">
            + Ajouter
          </button>
        </div>

      </form>
    </div>

    <!-- ── TABLEAU DES ÉTUDIANTS ─────────── -->
    <div>
      <?php if (empty($etudiants)): ?>
        <div class="empty">
          <div class="empty-icon">🎓</div>
          <p>Aucun étudiant enregistré pour l'instant.<br>Commence par en ajouter un !</p>
        </div>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($etudiants as $i => $e): ?>
                <tr>
                  <td>
                    <span style="font-family:'JetBrains Mono',monospace;
                                 color:var(--text-muted);font-size:0.75rem;">
                      <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($e['nom']) ?></td>
                  <td><?= htmlspecialchars($e['prenom']) ?></td>
                  <td><span class="badge"><?= htmlspecialchars($e['filiere']) ?></span></td>
                  <td>
                       <div class="actions">
                        <a href="update.php?id=<?= $e['id'] ?>"
                          class="btn btn-edit btn-sm">✎ Modifier</a>

                        <a href="delete.php?id=<?= $e['id'] ?>"
                          class="btn btn-danger btn-sm"
                          onclick="return confirm('Supprimer <?= htmlspecialchars($e['prenom']) ?> <?= htmlspecialchars($e['nom']) ?> ?')">
                          ✕ Supprimer
                        </a>
                      </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
    <!-- ── fin tableau ───────────────────── -->

  </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>