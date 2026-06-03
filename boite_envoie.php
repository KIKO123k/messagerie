<?php
session_start();

// Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'connexion.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages Envoyés - Messagerie Interne</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }
        .table thead {
            background-color: #667eea;
            color: white;
        }
        .table tbody tr:hover {
            background-color: #f9f9f9;
        }
        .message-preview {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="table-container">
            <h2 class="mb-4">📤 Messages Envoyés</h2>

            <?php
            try {
                $stmt = $pdo->prepare('SELECT M.IdMessage, U.Nom AS DestinataireNom, U.Prenom AS DestinatairePrenom, M.Sujet, M.Contenu FROM Messages M JOIN Utilisateurs U ON M.IdDestinataire = U.IdUtilisateur WHERE M.IdExpediteur = ? ORDER BY M.IdMessage DESC');
                $stmt->execute([$_SESSION['user_id']]);
                $messages = $stmt->fetchAll();

                if (empty($messages)) {
                    ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📤</div>
                        <h4>Aucun message envoyé</h4>
                        <p>Vous n\'avez pas encore envoyé de messages.</p>
                    </div>
                    <?php
                } else {
                    ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Destinataire</th>
                                    <th>Sujet</th>
                                    <th>Contenu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $message): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($message['DestinatairePrenom'] . ' ' . $message['DestinataireNom']) ?></strong>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($message['Sujet']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($message['Contenu']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                }
            } catch (PDOException $e) {
                ?>
                <div class="alert alert-danger">
                    Erreur lors du chargement des messages : <?= htmlspecialchars($e->getMessage()) ?>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
