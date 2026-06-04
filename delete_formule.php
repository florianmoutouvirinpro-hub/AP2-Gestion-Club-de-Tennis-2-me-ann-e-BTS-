<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('index.php');
    exit;
}

require 'db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Supprimer les inscriptions liées d'abord (contrainte FK)
    $stmt = $pdo->prepare('DELETE FROM inscription WHERE fk_idformule = ?');
    $stmt->execute([$id]);
    
    // Supprimer la formule
    $stmt = $pdo->prepare('DELETE FROM formule WHERE idformule = ?');
    $stmt->execute([$id]);
}

header('Location: formules.php');
exit;
?>
