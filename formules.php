<?php
session_start();
if (!isset($_SESSION['admin'])) header('Location: index.php');
require 'db.php';
$res = $pdo->query('SELECT * FROM formule ORDER BY idformule');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Formules</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="licencies.php">Licenciés</a>
    <a href="formules.php">Formules</a>
    <a href="politique.php">Confidentialité</a>
    <a href="logout.php">Déconnexion</a>
</nav>
<div class="container">
    <h2>Gestion Formules d'Adhésion</h2>
    <a href="ajout_formule.php"><button>Ajouter une Formule</button></a>
    <div class="table-responsive">
        <table>
            <tr><th>ID</th><th>Libellé</th><th>Actions</th></tr>
            <?php while ($row = $res->fetch()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['idformule']) ?></td>
                <td><?= htmlspecialchars($row['libelleformule']) ?></td>
                <td>
                    <a href="edit_formule.php?id=<?= $row['idformule'] ?>">✏️</a>
                    <a href="delete_formule.php?id=<?= $row['idformule'] ?>" onclick="return confirm('Confirmer suppression ?')">🗑️</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
