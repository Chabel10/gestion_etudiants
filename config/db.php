<?php
// ──────────────────────────────────────────
//  Connexion PDO à la base de données
// ──────────────────────────────────────────

define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_etudiants');
define('DB_USER', 'root');       // ← modifie selon ton config
define('DB_PASS', '');           // ← modifie selon ton config
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('<div style="font-family:monospace;color:#ef4444;padding:2rem;">
        ❌ Connexion DB échouée : ' . htmlspecialchars($e->getMessage()) . '
        <br><br>Vérifie les paramètres dans <code>config/db.php</code>
    </div>');
}
