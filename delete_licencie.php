<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('index.php');
    exit;
}

require 'db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare('DELETE FROM inscription WHERE fk_idlicencie = ?');
    $stmt->execute([$id]);
    
    $stmt = $pdo->prepare('DELETE FROM licencie WHERE idlicencie = ?');
    $stmt->execute([$id]);
}

header('Location: licencies.php');
exit;
?>
