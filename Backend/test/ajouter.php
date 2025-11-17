<?php
// Inclusion du fichier de connexion à la base de données
require_once 'config.php';
// Initialisation des messages de statut
$message = '';
// 1. Gérer la soumission du formulaire (méthode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// Récupération et nettoyage des données du formulaire
$titre = trim($_POST['titre']);
$auteur = trim($_POST['auteur']);
$annee = (int)$_POST['annee_publication'];
$description = trim($_POST['description']);
$id_categorie = (int)$_POST['id_categorie'];
$id_utilisateur = 1; // On fixe l'utilisateur à l'ID 1 pour ce TP
// Vérification simple des champs
if (empty($titre) || empty($auteur) || $id_categorie <= 0) {
    $message = "⚠ Veuillez remplir le titre, l'auteur et sélectionner une catégorie.";
} else {
try {
    $sql = "INSERT INTO Livre (titre, auteur, annee_publication, description, id_categorie, id_utilisateur)
    VALUES (:titre, :auteur, :annee, :description, :id_categorie, :id_utilisateur)";
    $stmt = $pdo->prepare($sql);
    // Liaison des valeurs aux marqueurs de la requête
    $stmt->execute([
    'titre' => $titre,
    'auteur' => $auteur,
    'annee' => $annee,
    'description' => $description,
    'id_categorie' => $id_categorie,
    'id_utilisateur' => $id_utilisateur
    ]);
    $message = "✅ Le livre **" . htmlspecialchars($titre) . "** a été ajouté avec succès!";
    } catch (PDOException $e) {
    $message = "❌ Erreur lors de l'ajout du livre : " . $e->getMessage();
    }
    }
    }
    // 2. Récupérer toutes les catégories pour les afficher dans le menu déroulant
    $categories = [];
    try {
    $stmt_cat = $pdo->query("SELECT id_categorie, nom_categorie FROM Categorie ORDER BY
    nom_categorie");
    $categories = $stmt_cat->fetchAll();
    } catch (PDOException $e) {
    $message .= "<br>❌ Erreur lors du chargement des catégories.";
    }
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
    <meta charset="UTF-8">
    <title>Ajouter un Livre</title>
    </head>
    <body>
    <?php include 'index.php'; // Inclusion simple pour la navigation et le titre ?>
    <hr>
    <h2>➕ Ajouter un Nouveau Livre</h2>
    <?php if ($message): ?>
<p style="padding: 10px; border: 1px solid #ddd; background: #f9f9f9;"><?= $message ?></p>
<?php endif; ?>
<form action="ajouter.php" method="POST">
<div>
<label for="titre">Titre :</label><br>
<input type="text" id="titre" name="titre" required>
</div>
<br>
<div>
<label for="auteur">Auteur :</label><br>
<input type="text" id="auteur" name="auteur" required>
</div>
<br>
<div>
<label for="annee_publication">Année de publication :</label><br>
<input type="number" id="annee_publication" name="annee_publication" min="1000" max="<?= date('Y')
?>" value="<?= date('Y') ?>">
</div>
<br>
<div>
<label for="id_categorie">Catégorie :</label><br>
<select id="id_categorie" name="id_categorie" required>
<option value="">-- Choisir une catégorie --</option>
<?php foreach ($categories as $cat): ?>
<option value="<?= $cat['id_categorie'] ?>"><?= htmlspecialchars($cat['nom_categorie']) ?></option>
<?php endforeach; ?>
</select>
</div>
<br>
<div>
<label for="description">Description/Résumé :</label><br>
<textarea id="description" name="description" rows="4"></textarea>
</div>
<br>
<button type="submit">Enregistrer le Livre</button>
</form>
</body>
</html>