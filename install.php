<?php
/**
 * Script d'installation et diagnostic - Corrige l'erreur "Unknown column"
 */

// Connexion à MySQL (sans base de données)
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
    die('❌ Erreur de connexion MySQL: ' . $e->getMessage() . '<br>Vérifiez que MySQL est démarré et l\'identifiant est root avec mot de passe vide.');
}

$installation_ok = false;
$message_erreur = '';

try {
    // Créer la base de données
    $pdo->exec('CREATE DATABASE IF NOT EXISTS messagerie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    
    // Sélectionner la base
    $pdo->exec('USE messagerie');
    
    // SUPPRIMER LES ANCIENNES TABLES (FIX POUR L'ERREUR "Unknown column")
    $pdo->exec('DROP TABLE IF EXISTS messages');
    $pdo->exec('DROP TABLE IF EXISTS utilisateurs');
    
    // Créer les tables avec la bonne structure
    $pdo->exec("
    CREATE TABLE `utilisateurs` (
      `IdUtilisateur` int NOT NULL AUTO_INCREMENT,
      `Nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
      `Prenom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
      `Email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
      `MotDePasse` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
      `Photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'default.png',
      `DateCreation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`IdUtilisateur`),
      UNIQUE KEY `Email` (`Email`)
    ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    $pdo->exec("
    CREATE TABLE `messages` (
      `IdMessage` int NOT NULL AUTO_INCREMENT,
      `IdExpediteur` int NOT NULL,
      `IdDestinataire` int NOT NULL,
      `Objet` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
      `Message` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
      `DateEnvoi` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`IdMessage`),
      KEY `IdExpediteur` (`IdExpediteur`),
      KEY `IdDestinataire` (`IdDestinataire`),
      CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`IdExpediteur`) REFERENCES `utilisateurs` (`IdUtilisateur`) ON DELETE CASCADE,
      CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`IdDestinataire`) REFERENCES `utilisateurs` (`IdUtilisateur`) ON DELETE CASCADE
    ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Insérer les utilisateurs de test (TOUS EN TEXTE BRUT POUR COMPATIBILITÉ)
    $pdo->exec("
    INSERT INTO `utilisateurs` (`Nom`, `Prenom`, `Email`, `MotDePasse`, `Photo`) VALUES
    ('Nider', 'Adam', 'nider.adam@gmail.com', 'azerty', 'default.png'),
    ('Dupont', 'Marie', 'marie.dupont@gmail.com', 'azerty', 'default.png'),
    ('Martin', 'Jean', 'jean.martin@gmail.com', 'azerty', 'default.png'),
    ('Bernard', 'Sophie', 'sophie.bernard@gmail.com', 'azerty', 'default.png'),
    ('Leclerc', 'Paul', 'paul.leclerc@gmail.com', 'azerty', 'default.png')
    ");
    
    $installation_ok = true;
    
} catch (Exception $e) {
    $message_erreur = $e->getMessage();
}

?>


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Messagerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container-install {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        .section {
            margin: 30px 0;
        }
        table {
            font-size: 14px;
            margin-top: 15px;
        }
        .btn-group-custom {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="container-install">
        <h1 class="text-center mb-4">⚙️ Configuration de la Messagerie</h1>

        <?php if ($installation_ok): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h5>✅ Installation réussie!</h5>
                <p>La base de données a été créée et configurée correctement avec les colonnes requises.</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <div class="section">
                <h4>📊 État de la base de données</h4>
                
                <h5 class="mt-3">Table: <code>utilisateurs</code></h5>
                <table class="table table-bordered table-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>Colonne</th>
                            <th>Type</th>
                            <th>Null</th>
                            <th>Clé</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $result = $pdo->query('DESCRIBE utilisateurs');
                            while ($row = $result->fetch()) {
                                echo '<tr>';
                                echo '<td><code>' . htmlspecialchars($row['Field']) . '</code></td>';
                                echo '<td>' . htmlspecialchars($row['Type']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['Null']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['Key']) . '</td>';
                                echo '</tr>';
                            }
                        } catch (Exception $e) {
                            echo '<tr><td colspan="4" class="text-danger">Erreur: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>

                <h5 class="mt-4">Table: <code>messages</code></h5>
                <table class="table table-bordered table-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>Colonne</th>
                            <th>Type</th>
                            <th>Null</th>
                            <th>Clé</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $result = $pdo->query('DESCRIBE messages');
                            while ($row = $result->fetch()) {
                                echo '<tr>';
                                echo '<td><code>' . htmlspecialchars($row['Field']) . '</code></td>';
                                echo '<td>' . htmlspecialchars($row['Type']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['Null']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['Key']) . '</td>';
                                echo '</tr>';
                            }
                        } catch (Exception $e) {
                            echo '<tr><td colspan="4" class="text-danger">Erreur: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="section">
                <h4>👥 Utilisateurs créés</h4>
                <table class="table table-striped">
                    <tr>
                        <td><strong>Email</strong></td>
                        <td><code>nider.adam@gmail.com</code></td>
                        <td><strong>Mot de passe:</strong> <code>azerty</code></td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td><code>marie.dupont@gmail.com</code></td>
                        <td><strong>Mot de passe:</strong> <code>azerty</code></td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td><code>jean.martin@gmail.com</code></td>
                        <td><strong>Mot de passe:</strong> <code>azerty</code></td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td><code>sophie.bernard@gmail.com</code></td>
                        <td><strong>Mot de passe:</strong> <code>azerty</code></td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td><code>paul.leclerc@gmail.com</code></td>
                        <td><strong>Mot de passe:</strong> <code>azerty</code></td>
                    </tr>
                </table>
            </div>

            <div class="alert alert-info">
                <strong>✅ Prêt à utiliser!</strong> Vous pouvez maintenant accéder à l'application.
            </div>

            <div class="btn-group-custom">
                <a href="index.php" class="btn btn-primary btn-lg">🔐 Aller à la connexion</a>
                <a href="install.php" class="btn btn-secondary btn-lg">🔄 Réinstaller</a>
            </div>

        <?php else: ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5>❌ Erreur lors de l'installation</h5>
                <p><code><?= htmlspecialchars($message_erreur) ?></code></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <div class="section">
                <h4>⚠️ Diagnostic</h4>
                <ul>
                    <li>✓ Vérifiez que MySQL est démarré (XAMPP Control Panel)</li>
                    <li>✓ Vérifiez que l'utilisateur est <code>root</code></li>
                    <li>✓ Vérifiez que le mot de passe est vide</li>
                    <li>✓ Essayez d'accéder à <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>
                </ul>
            </div>

            <div class="btn-group-custom">
                <a href="install.php" class="btn btn-primary btn-lg">🔄 Réessayer</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
