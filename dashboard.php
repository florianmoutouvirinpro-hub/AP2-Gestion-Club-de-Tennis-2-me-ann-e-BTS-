<?php
require 'auth.php';
require 'db.php';

// Compteurs existants (comme ton ancien dashboard)
$nlic = $pdo->query('SELECT COUNT(*) FROM licencie')->fetchColumn();
$nfor = $pdo->query('SELECT COUNT(*) FROM formule')->fetchColumn();
$nsem = $pdo->query('SELECT COUNT(*) FROM inscription i JOIN licencie l ON i.fk_idlicencie = l.idlicencie')->fetchColumn();

// NOUVEAUX compteurs pour l'atelier pro
$nperso = $pdo->query('SELECT COUNT(*) FROM personnel')->fetchColumn();
$nperso_actif = $pdo->query('SELECT COUNT(*) FROM personnel WHERE actif = 1')->fetchColumn();

$nb_fonctions = $pdo->query('SELECT COUNT(*) FROM fonction_bureau')->fetchColumn();
$nb_mandats_en_cours = $pdo->query('SELECT COUNT(*) FROM mandat_bureau WHERE date_fin IS NULL')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Club de Tennis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Tableau de bord - Administration</h1>
        
        <div class="stats-grid">
            <!-- Licenciés -->
            <div class="stat-card">
                <h3>Licenciés</h3>
                <div class="stat-number"><?= $nlic ?></div>
                <a href="licencies.php">Gérer</a>
            </div>

            <!-- Formules -->
            <div class="stat-card">
                <h3>Formules</h3>
                <div class="stat-number"><?= $nfor ?></div>
                <a href="formules.php">Gérer</a>
            </div>

            <!-- Inscriptions -->
            <div class="stat-card">
                <h3>Inscriptions</h3>
                <div class="stat-number"><?= $nsem ?></div>
                <a href="affecter_formule.php">Affecter</a>
            </div>

            <!-- PERSONNEL NOUVEAU -->
            <div class="stat-card">
                <h3>Personnel</h3>
                <div class="stat-number"><?= $nperso_actif ?> / <?= $nperso ?></div>
                <a href="personnel.php">Gérer</a>
            </div>

            <!-- BUREAU NOUVEAU -->
            <div class="stat-card">
                <h3>Bureau actuel</h3>
                <div class="stat-number"><?= $nb_mandats_en_cours ?></div>
                <a href="bureau.php">Voir</a>
            </div>
        </div>
    </div>
</body>
</html>
