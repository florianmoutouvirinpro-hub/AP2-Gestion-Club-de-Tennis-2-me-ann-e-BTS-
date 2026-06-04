<?php
require 'auth.php';
require 'db.php';

// Bureau actuel (mandats en cours)
$bureau_actuel = $pdo->query("
    SELECT m.*, l.nom, l.prenom, l.email, f.libelle as fonction
    FROM mandat_bureau m 
    JOIN licencie l ON m.fk_id_licencie = l.idlicencie 
    JOIN fonction_bureau f ON m.fk_id_fonction = f.id_fonction 
    WHERE m.date_fin IS NULL 
    ORDER BY f.libelle
")->fetchAll();

// Historique mandats
$historique = $pdo->query("
    SELECT m.*, l.nom, l.prenom, f.libelle as fonction
    FROM mandat_bureau m 
    JOIN licencie l ON m.fk_id_licencie = l.idlicencie 
    JOIN fonction_bureau f ON m.fk_id_fonction = f.id_fonction 
    WHERE m.date_fin IS NOT NULL 
    ORDER BY m.date_fin DESC 
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bureau du Club</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- HEADER NAVIGATION -->
    <nav>
        <a href="dashboard.php">Tableau de bord</a>
        <a href="licencies.php">Licenciés</a>
        <a href="formules.php">Formules</a>
        <a href="personnel.php">Personnel</a>
        <a href="bureau.php" class="active">Bureau</a>
        <a href="logout.php">Déconnexion</a>
    </nav>

    <div class="container">
        <h1>Bureau du Club - Composition Actuelle</h1>

        <!-- Ajouter mandat -->
        <div style="margin: 2rem 0;">
            <h2>Ajouter un mandat</h2>
            <form method="POST" style="max-width: 500px;">
                <!-- Formulaire identique à tes screenshots -->
                <select name="fk_id_licencie" required>
                    <option value="">Sélectionner un licencié</option>
                    <?php foreach($pdo->query("SELECT idlicencie, nom, prenom FROM licencie ORDER BY nom")->fetchAll() as $l): ?>
                        <option value="<?= $l['idlicencie'] ?>"><?= htmlspecialchars($l['nom'].' '.$l['prenom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="fk_id_fonction" required>
                    <option value="">Fonction</option>
                    <?php foreach($pdo->query("SELECT id_fonction, libelle FROM fonction_bureau ORDER BY libelle")->fetchAll() as $f): ?>
                        <option value="<?= $f['id_fonction'] ?>"><?= htmlspecialchars($f['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="date_debut" required>
                <input type="date" name="date_fin">
                <button type="submit" name="ajouter_mandat">Ajouter</button>
            </form>
        </div>

        <!-- Composition actuelle -->
        <div style="margin: 2rem 0;">
            <h2>Composition actuelle</h2>
            <?php if(empty($bureau_actuel)): ?>
                <p>Aucun mandat en cours</p>
            <?php else: ?>
                <?php foreach($bureau_actuel as $membre): ?>
                <div style="background: #f0f8ff; padding: 1.5rem; margin: 1rem 0; border-radius: 12px; border-left: 5px solid purple;">
                    <h3 style="color: purple; margin: 0 0 0.5rem 0;"><?= htmlspecialchars($membre['fonction']) ?></h3>
                    <p><?= htmlspecialchars($membre['nom'].' '.$membre['prenom']) ?> - <?= $membre['email'] ?></p>
                    <p><small>Début: <?= $membre['date_debut'] ?></small></p>
                    <button style="background: orange;">Terminer mandat</button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Historique -->
        <div style="margin: 2rem 0;">
            <h2>Historique des mandats</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Fonction</th>
                            <th>Licencié</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($historique as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['fonction']) ?></td>
                            <td><?= htmlspecialchars($m['nom'].' '.$m['prenom']) ?></td>
                            <td><?= $m['date_debut'] ?></td>
                            <td><?= $m['date_fin'] ?></td>
                            <td><a href="#" style="color: green;">✏️</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer style="text-align: center; padding: 2rem; background: #23238D; color: white; margin-top: 2rem;">
        © 2026 Application Administration Club de Tennis
    </footer>
</body>
</html>
