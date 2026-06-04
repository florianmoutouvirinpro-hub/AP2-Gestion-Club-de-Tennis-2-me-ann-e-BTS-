<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

require 'db.php';

$id_licencie = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Récupérer info licencié
$stmt_lic = $pdo->prepare('SELECT nom, prenom FROM licencie WHERE idlicencie = ?');
$stmt_lic->execute([$id_licencie]);
$licencie = $stmt_lic->fetch();

if (!$licencie) {
    header('Location: licencies.php');
    exit;
}

// Récupérer ID formules DÉJÀ affectées à ce licencié
$stmt_formules_exist = $pdo->prepare('SELECT fk_idformule FROM inscription WHERE fk_idlicencie = ?');
$stmt_formules_exist->execute([$id_licencie]);
$formules_exist_ids = $stmt_formules_exist->fetchAll(PDO::FETCH_COLUMN);

// Traiter soumission
$message = '';
if ($_POST) {
    $id_formule = (int)$_POST['idformule'];
    
    // Vérifier doublon
    $stmt_check = $pdo->prepare('SELECT COUNT(*) FROM inscription WHERE fk_idlicencie = ? AND fk_idformule = ?');
    $stmt_check->execute([$id_licencie, $id_formule]);
    
    if ($stmt_check->fetchColumn() == 0) {
        $stmt_insert = $pdo->prepare('INSERT INTO inscription (fk_idlicencie, fk_idformule) VALUES (?, ?)');
        $stmt_insert->execute([$id_licencie, $id_formule]);
        $message = '✅ Formule affectée avec succès !';
    } else {
        $message = '❌ Cette formule est déjà affectée !';
    }
}

// Récupérer TOUTES les formules avec libellés pour affichage
$stmt_formules_current = $pdo->prepare('SELECT f.idformule, f.libelleformule FROM formule f JOIN inscription i ON f.idformule = i.fk_idformule WHERE i.fk_idlicencie = ?');
$stmt_formules_current->execute([$id_licencie]);
$formules_current = $stmt_formules_current->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affecter Formule - <?= htmlspecialchars($licencie['prenom'] . ' ' . $licencie['nom']) ?></title>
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
    <h2>Affecter Formule à <?= htmlspecialchars($licencie['prenom'] . ' ' . $licencie['nom']) ?></h2>
    
    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <div class="formules-current">
        <h3>📋 Formules actuelles (<?= count($formules_current) ?>)</h3>
        <?php if (empty($formules_current)): ?>
            <p class="no-formule">Aucune formule affectée</p>
        <?php else: ?>
            <div class="formules-grid">
                <?php foreach ($formules_current as $f): ?>
                    <span class="formule-tag current"><?= htmlspecialchars($f['libelleformule']) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <h3>➕ Affecter une nouvelle formule :</h3>
    <form method="post">
        <select name="idformule" required>
            <option value="">📂 Sélectionner une formule disponible...</option>
            <?php
            $stmt_all = $pdo->query('SELECT idformule, libelleformule FROM formule ORDER BY libelleformule');
            while ($formule = $stmt_all->fetch()):
                $disabled = in_array($formule['idformule'], $formules_exist_ids) ? 'disabled' : '';
                $style = $disabled ? 'style="color: #999; background: #f5f5f5;"' : '';
            ?>
                <option value="<?= $formule['idformule'] ?>" <?= $disabled ?> <?= $style ?>>
                    <?= htmlspecialchars($formule['libelleformule']) ?> <?= $disabled ? '(Déjà affectée)' : '' ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">✅ Affecter Formule</button>
        <a href="licencies.php" class="btn-back">← Retour à la liste</a>
    </form>
</div>
</body>
</html>
