<?php
// Inclusion du fichier de connexion
require_once 'config.php';
$livres = [];
try {
// Requête SQL pour récupérer tous les livres et le nom de leur catégorie associée
$sql = "SELECT
l.id_livre, l.titre, l.auteur, l.annee_publication, c.nom_categorie
FROM
Livres l
JOIN
Categorie c ON l.id_categorie = c.id_categorie
ORDER BY
l.titre ASC";

$stmt = $pdo->query($sql);
$livres = $stmt->fetchAll();
} catch (PDOException $e) {
$error_message = "❌ Erreur de chargement des livres : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des Livres</title>
<style>
table { border-collapse: collapse; width: 80%; margin-top: 20px; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
</style>
</head>
<body>
<?php include 'index.php'; // Inclusion de la navigation ?>
<hr>
<h2>📖 Liste de Tous les Livres (Total : <?= count($livres) ?>)</h2>
<?php if (isset($error_message)): ?>
<p style="color: red;"><?= $error_message ?></p>
<?php elseif (empty($livres)): ?>
<p>Aucun livre n'est encore enregistré dans la bibliothèque. <a href="ajouter.php">Ajoutez-en un maintenant
!</a></p>
<?php else: ?>
<table>
<thead>
<tr>
<th>ID</th>
<th>Titre</th>
<th>Auteur</th>
<th>Année</th>
<th>Catégorie</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach ($livres as $livre): ?>
    <tr>
    <td><?= htmlspecialchars($livre['id_livre']) ?></td>
    <td><?= htmlspecialchars($livre['titre']) ?></td>
    <td><?= htmlspecialchars($livre['auteur']) ?></td>
    <td><?= htmlspecialchars($livre['annee_publication']) ?></td>
    <td><?= htmlspecialchars($livre['nom_categorie']) ?></td>
    <td><a href="detail.php?id=<?= $livre['id_livre'] ?>">Voir Détail</a></td>
    </tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</body>
</html>