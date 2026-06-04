<?php
session_start();
if (!isset($_SESSION['admin'])) header('Location: index.php');
require 'db.php';

if ($_POST) {
    $numerolicence = htmlspecialchars($_POST['numerolicence']);
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $adresse = htmlspecialchars($_POST['adresse'] ?? '');
    $datenaissance = $_POST['datenaissance'];
    $dateadhesion = $_POST['dateadhesion'];
    
    $stmt = $pdo->prepare("INSERT INTO licencie (numerolicence, nom, prenom, email, telephone, adresse, datenaissance, dateadhesion) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$numerolicence, $nom, $prenom, $email, $telephone, $adresse, $datenaissance, $dateadhesion]);
    header('Location: licencies.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Licencié</title>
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
    <h2>Ajouter un Licencié</h2>
    <form method="post">
        <input name="numerolicence" required placeholder="Numéro Licence">
        <input name="nom" required placeholder="Nom">
        <input name="prenom" required placeholder="Prénom">
        <input name="email" required placeholder="Email" type="email">
        <input name="telephone" placeholder="Téléphone">
        <input name="adresse" placeholder="Adresse">
        <input name="datenaissance" type="date" required>
        <input name="dateadhesion" type="date" required>
        <button type="submit">Ajouter</button>
    </form>
</div>
</body>
</html>
