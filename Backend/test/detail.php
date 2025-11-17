<?php
require_once 'config.php';
$livre = null;
$error_message = '';
// 1. Vérifier si un ID est passé dans l'URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
$id_livre = (int)$_GET['id'];
try {
// Requête SQL préparée pour récupérer les infos complètes d'un seul livre
$sql = "SELECT
l.*, c.nom_categorie, u.nom as nom_utilisateur
FROM
Livre l
JOIN
Categorie c ON l.id_categorie = c.id_categorie
JOIN
Utilisateur u ON l.id_utilisateur = u.id_utilisateur
WHERE
l.id_livre = :id_livre";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id_livre' => $id_livre]);
$livre = $stmt->fetch(); // Récupère une seule ligne
if (!$livre) {
$error_message = "❌ Livre non trouvé dans la base de données.";
}
} catch (PDOException $e) {
$error_message = "❌ Erreur de base de données lors de la recherche : " . $e->getMessage();
}
} else {
$error_message = "⚠ ID de livre manquant ou invalide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détail du Livre</title>
</head>
<body>
<?php include 'index.php'; // Inclusion de la navigation ?>
<hr>
<?php if ($error_message): ?>
<h2>Détail du Livre</h2>
<p style="color: red;"><?= $error_message ?></p>
<p><a href="liste.php">Retour à la liste</a></p>
<?php elseif ($livre): ?>
<h2>📖 Détail du Livre : <?= htmlspecialchars($livre['titre']) ?></h2>
<ul>
<li>**Auteur :** <?= htmlspecialchars($livre['auteur']) ?></li>
<li>**Année de Publication :** <?= htmlspecialchars($livre['annee_publication']) ?></li>
<li>**Catégorie :** <?= htmlspecialchars($livre['nom_categorie']) ?></li>
<li>**Ajouté par :** <?= htmlspecialchars($livre['nom_utilisateur']) ?></li>
</ul>
<h3>Résumé/Description :</h3>
<p style="border: 1px solid #eee; padding: 15px;"><?= nl2br(htmlspecialchars($livre['description'] ?? 'Pas de
description fournie.')) ?></p>
<p><a href="liste.php">Retour à la liste des livres</a></p>
<?php endif; ?>
</body>
</html>