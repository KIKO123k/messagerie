<?php
require_once 'connexion.php';

echo "<h1>🔧 Diagnostic et Configuration Base de Données</h1>";

try {
    // Vérifier la structure de la table utilisateurs
    echo "<h2>Table: utilisateurs</h2>";
    $result = $pdo->query("DESCRIBE utilisateurs");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Vérifier la structure de la table messages
    echo "<h2>Table: messages</h2>";
    $result = $pdo->query("DESCRIBE messages");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Compter les utilisateurs
    echo "<h2>Statistiques</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM utilisateurs");
    $row = $stmt->fetch();
    echo "<p><strong>Utilisateurs:</strong> " . $row['total'] . "</p>";

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM messages");
    $row = $stmt->fetch();
    echo "<p><strong>Messages:</strong> " . $row['total'] . "</p>";

    echo "<h2>✅ Base de données opérationnelle</h2>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ Erreur: " . htmlspecialchars($e->getMessage()) . "</h2>";
    echo "<p>Si la table n'existe pas, veuillez exécuter le script SQL suivant dans phpMyAdmin:</p>";
    echo "<pre>";
    readfile('DATABASE.sql');
    echo "</pre>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Diagnostic</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #667eea; color: white; }
        h1, h2 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
