<?php
session_start();
require_once 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login']) && isset($_POST['mdp'])) {
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];
    $stmt = $pdo->prepare('SELECT * FROM admin WHERE login = ?');
    $stmt->execute([$login]);
    $user = $stmt->fetch();
   if ($user && password_verify($mdp, $user['password'])) {
        $_SESSION['admin'] = $user['login'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Identifiants incorrects";
    }
}
?>
