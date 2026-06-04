<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}
require 'db.php';

// Afficher message succès
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
} else {
    $success = '';
}

$res = $pdo->query('SELECT * FROM licencie ORDER BY nom');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Licenciés</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="licencies.php" class="active">Licenciés</a>
    <a href="formules.php">Formules</a>
    <a href="politique.php">Confidentialité</a>
    <a href="logout.php">Déconnexion</a>
</nav>
<div class="container">
    <h2>Gestion des Licenciés</h2>
    
    <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    
    <a href="ajout_licencie.php"><button>Ajouter un Licencié</button></a>
    
    <div class="table-responsive">
        <table>
            <tr><th>Licence</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Tél</th><th>Formules</th><th>Actions</th></tr>
            <?php while ($row = $res->fetch()): 
                // Récupérer formules du licencié
                $stmt_formules = $pdo->prepare('SELECT f.libelleformule FROM formule f JOIN inscription i ON f.idformule = i.fk_idformule WHERE i.fk_idlicencie = ?');
                $stmt_formules->execute([$row['idlicencie']]);
                $formules = $stmt_formules->fetchAll(PDO::FETCH_COLUMN);
            ?>
            <tr>
                <td><?= htmlspecialchars($row['numerolicence']) ?></td>
                <td><?= htmlspecialchars($row['nom']) ?></td>
                <td><?= htmlspecialchars($row['prenom']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telephone'] ?? 'N/A') ?></td>
                <td>
                    <?php if (empty($formules)): ?>
                        <span class="no-formule">Aucune formule</span>
                    <?php else: ?>
                        <div class="formules-list">
                            <?php foreach ($formules as $formule): ?>
                                <span class="formule-tag"><?= htmlspecialchars($formule) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="affecter_formule.php?id=<?= $row['idlicencie'] ?>" class="btn-affecter" title="Affecter formule">➕</a>
                    <a href="edit_licencie.php?id=<?= $row['idlicencie'] ?>">✏️</a>
                    <a href="delete_licencie.php?id=<?= $row['idlicencie'] ?>" onclick="return confirm('Confirmer suppression ?')">🗑️</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>