<?php
require 'auth.php';
require 'db.php';

// Recherche
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_sql = $search ? "WHERE l.nom LIKE '%$search%' OR l.prenom LIKE '%$search%'" : '';

// Ajout personnel
if ($_POST && isset($_POST['ajouter_personnel'])) {
    $fk_id_licencie = (int)$_POST['fk_id_licencie'];
    $fk_id_type = (int)$_POST['fk_id_type'];
    $date_entree = $_POST['date_entree'];
    $date_sortie = $_POST['date_sortie'] ?: null;
    $actif = isset($_POST['actif']) ? 1 : 0;
    $remarques = $_POST['remarques'] ?: null;

    $sql = "INSERT INTO personnel (fk_id_licencie, fk_id_type, date_entree, date_sortie, actif, remarques) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fk_id_licencie, $fk_id_type, $date_entree, $date_sortie, $actif, $remarques]);
    $message = "Personnel ajouté avec succès !";
}

// Liste personnel
$sql = "SELECT p.*, l.nom, l.prenom, l.email, t.libelle 
        FROM personnel p 
        JOIN licencie l ON p.fk_id_licencie = l.idlicencie 
        JOIN type_personnel t ON p.fk_id_type = t.id_type 
        $search_sql 
        ORDER BY l.nom, l.prenom";
$stmt = $pdo->query($sql);
$personnels = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion du Personnel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- HEADER NAVIGATION -->
    <nav>
        <a href="dashboard.php">Tableau de bord</a>
        <a href="licencies.php">Licenciés</a>
        <a href="formules.php">Formules</a>
        <a href="personnel.php" class="active">Personnel</a>
        <a href="bureau.php">Bureau</a>
        <a href="logout.php">Déconnexion</a>
    </nav>

    <div class="container">
        <h1>Gestion du Personnel</h1>

        <!-- Formulaire recherche -->
        <form method="GET">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Rechercher un nom/prénom">
            <button type="submit">Rechercher</button>
        </form>

        <!-- Formulaire ajout -->
        <div style="margin: 2rem 0;">
            <h2>Ajouter un membre du personnel</h2>
            <form method="POST">
                <select name="fk_id_licencie" required>
                    <option value="">Sélectionner un licencié</option>
                    <?php
                    $licencies = $pdo->query("SELECT idlicencie, nom, prenom FROM licencie ORDER BY nom")->fetchAll();
                    foreach($licencies as $l) {
                        echo "<option value='{$l['idlicencie']}'>" . htmlspecialchars($l['nom'].' '.$l['prenom']) . "</option>";
                    }
                    ?>
                </select>
                <select name="fk_id_type" required>
                    <option value="">Type de personnel</option>
                    <?php
                    $types = $pdo->query("SELECT id_type, libelle FROM type_personnel")->fetchAll();
                    foreach($types as $t) {
                        echo "<option value='{$t['id_type']}'>" . htmlspecialchars($t['libelle']) . "</option>";
                    }
                    ?>
                </select>
                <input type="date" name="date_entree" required>
                <input type="date" name="date_sortie">
                <textarea name="remarques" placeholder="Remarques"></textarea>
                <label><input type="checkbox" name="actif" checked> Actif</label>
                <button type="submit" name="ajouter_personnel">Ajouter</button>
            </form>
        </div>

        <!-- Tableau personnel -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date entrée</th>
                        <th>Date sortie</th>
                        <th>Actif</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($personnels as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['libelle']) ?></td>
                        <td><?= htmlspecialchars($p['nom'].' '.$p['prenom']) ?></td>
                        <td><?= htmlspecialchars($p['email']) ?></td>
                        <td><?= $p['date_entree'] ?></td>
                        <td><?= $p['date_sortie'] ?: '-' ?></td>
                        <td><?= $p['actif'] ? '✅' : '❌' ?></td>
                        <td>
                            <a href="#" style="color: green;">✏️</a>
                            <a href="#" style="color: red;">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <footer style="text-align: center; padding: 2rem; background: #23238D; color: white; margin-top: 2rem;">
        © 2026 Application Administration Club de Tennis
    </footer>
</body>
</html>
