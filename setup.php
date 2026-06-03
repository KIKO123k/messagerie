<?php
try {
    $pdo = new PDO(
        'mysql:host=localhost;charset=utf8mb4',
        'root',
        '',
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $e) {
    die('Erreur MySQL: ' . $e->getMessage());
}

$ok = false;
$erreur = '';

try {
    $pdo->exec('CREATE DATABASE IF NOT EXISTS messagerie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE messagerie');
    
    $pdo->exec('DROP TABLE IF EXISTS Messages');
    $pdo->exec('DROP TABLE IF EXISTS Utilisateurs');
    
    $pdo->exec("
    CREATE TABLE Utilisateurs (
      IdUtilisateur INT PRIMARY KEY AUTO_INCREMENT,
      Nom VARCHAR(100) NOT NULL,
      Prenom VARCHAR(100) NOT NULL,
      Email VARCHAR(150) NOT NULL UNIQUE,
      MotDePasse VARCHAR(255) NOT NULL,
      Photo VARCHAR(255),
      DateCreation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
    CREATE TABLE Messages (
      IdMessage INT PRIMARY KEY AUTO_INCREMENT,
      IdExpediteur INT NOT NULL,
      IdDestinataire INT NOT NULL,
      Sujet VARCHAR(255) NOT NULL,
      Contenu LONGTEXT NOT NULL,
      DateHeureEnvoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (IdExpediteur) REFERENCES Utilisateurs(IdUtilisateur) ON DELETE CASCADE,
      FOREIGN KEY (IdDestinataire) REFERENCES Utilisateurs(IdUtilisateur) ON DELETE CASCADE,
      INDEX idx_expediteur (IdExpediteur),
      INDEX idx_destinataire (IdDestinataire)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
    INSERT INTO Utilisateurs (Nom, Prenom, Email, MotDePasse, Photo) VALUES
    ('Nider', 'Adam', 'nider.adam@gmail.com', 'azerty', NULL),
    ('Dupont', 'Marie', 'marie.dupont@gmail.com', 'azerty', NULL),
    ('Martin', 'Jean', 'jean.martin@gmail.com', 'azerty', NULL),
    ('Bernard', 'Sophie', 'sophie.bernard@gmail.com', 'azerty', NULL)
    ");
    
    $ok = true;
    
} catch (Exception $e) {
    $erreur = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration - Messagerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 40px 20px; }
        .container-setup { background: white; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); padding: 40px; max-width: 800px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="container-setup">
        <h1 class="text-center mb-4">⚙️ Configuration - Messagerie Interne</h1>

        <?php if ($ok): ?>
            <div class="alert alert-success">
                <h5>✅ Installation réussie!</h5>
                <p>Tables créées avec la structure exacte requise.</p>
            </div>

            <div class="text-center">
                <a href="index.php" class="btn btn-primary btn-lg">Aller à la connexion →</a>
            </div>

        <?php else: ?>
            <div class="alert alert-danger">
                <h5>❌ Erreur</h5>
                <p><code><?= htmlspecialchars($erreur) ?></code></p>
            </div>
            <div class="text-center">
                <a href="setup.php" class="btn btn-primary">Réessayer</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
