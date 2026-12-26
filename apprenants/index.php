<?php
require __DIR__ . '/../config/database.php' ;
$apprenant = $pdo->query('SELECT a.id AS apprenants_id , a.nom_complet , a.email , a.nom_classe FROM apprenants AS a')->fetchAll();

?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
<?php if(isset($_GET['succes']) && $_GET['succes'] == 'ajout') { ?>
<div class = "alert alert-success">L'apprenant a bien ete enregistre.</div>
<?php } ?>
<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($apprenant as $ap): ?>
            <tr>
               
                <td><?= htmlspecialchars($ap['nom_complet'])?></td>
                <td><?= htmlspecialchars($ap['email']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($ap['nom_classe'])?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=1">Modifier</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value="1">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
           
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
