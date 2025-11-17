<?php
    // Paramètres de connexion
    $host = 'localhost'; // 127.0.0.1 Hôte de la BDD (généralement localhost pour XAMPP)
    $db = 'library'; // Nom de la BDD créée
    $user = 'root'; // Utilisateur par défaut de MySQL dans XAMPP
    $pass = ''; // Mot de passe par défaut de MySQL dans XAMPP (vide)
    // Chaîne de connexion DSN
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    // Options PDO (PHP Data Objects)
    $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Afficher les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Récupérer les résultats sous forme de tableau associatif
    PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
    // Création de l'instance PDO (la connexion)
    $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        // En cas d'erreur de connexion, affiche le message d'erreur et arrête le script
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
?>