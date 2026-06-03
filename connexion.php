<?php
// Configuration de la connexion PDO à la base de données
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=messagerie;charset=utf8mb4',
        'root',
        'root', // <- Le mot de passe devient "root" ici
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
?>
