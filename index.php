<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <form method="POST">
            <h2>Connexion Administrateur</h2>
            <input type="text" name="login" required placeholder="Login">
            <input type="password" name="mdp" required placeholder="Mot de passe">
            <button type="submit">Connexion</button>
            <?php if (!empty($error)) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>
        </form>
    </div>
</body>
</html>