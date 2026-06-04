<?php
session_start();
if (!isset($_SESSION['admin'])) header('Location: index.php');
require 'db.php';

if ($_POST) {
    $libelleformule = htmlspecialchars($_POST['libelleformule']);
    $stmt = $pdo->prepare("INSERT INTO formule (libelleformule) VALUES (?)");
    $stmt->execute([$libelleformule]);
    header('Location: formules.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Formule</title>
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
    <h2>Ajouter une Formule d'Adhésion</h2>
    <form method="post">
        <input name="libelleformule" required placeholder="Ex: Cours Collectif, Championnat..." maxlength="100">
        <button type="submit">Ajouter Formule</button>
        <a href="formules.php" class="btn-back">← Retour</a>
    </form>
</div>
</body>
</html>