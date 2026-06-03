<?php
session_start();

// Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'connexion.php';

$message_succes = '';
$message_erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destinataire_id = intval($_POST['destinataire'] ?? 0);
    $sujet = trim($_POST['sujet'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');

    if (empty($destinataire_id) || empty($sujet) || empty($contenu)) {
        $message_erreur = 'Veuillez remplir tous les champs.';
    } elseif ($destinataire_id === $_SESSION['user_id']) {
        $message_erreur = 'Vous ne pouvez pas envoyer un message à vous-même.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT IdUtilisateur FROM Utilisateurs WHERE IdUtilisateur = ?');
            $stmt->execute([$destinataire_id]);
            if ($stmt->rowCount() === 0) {
                $message_erreur = 'Destinataire invalide.';
            } else {
                $stmt = $pdo->prepare('
                    INSERT INTO Messages (IdExpediteur, IdDestinataire, Sujet, Contenu, DateHeureEnvoi)
                    VALUES (?, ?, ?, ?, NOW())
                ');
                $stmt->execute([$_SESSION['user_id'], $destinataire_id, $sujet, $contenu]);
                $message_succes = '✅ Message envoyé avec succès !';
            }
        } catch (PDOException $e) {
            $message_erreur = 'Erreur lors de l\'envoi du message.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoyer un message - Messagerie Interne</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 20px;
            max-width: 600px;
        }
        .form-container h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-send {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px;
            font-weight: 600;
        }
        .btn-send:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="form-container">
            <h2>✉️ Rédiger un message</h2>

            <?php if (!empty($message_erreur)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message_erreur) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($message_succes)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message_succes) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="destinataire" class="form-label">Destinataire</label>
                    <select class="form-select" id="destinataire" name="destinataire" required>
                        <option value="">-- Sélectionnez un destinataire --</option>
                        <?php
                        try {
                            $stmt = $pdo->prepare('
                                SELECT IdUtilisateur, Nom, Prenom
                                FROM Utilisateurs
                                WHERE IdUtilisateur != ?
                                ORDER BY Prenom, Nom
                            ');
                            $stmt->execute([$_SESSION['user_id']]);
                            $utilisateurs = $stmt->fetchAll();

                            foreach ($utilisateurs as $u) {
                                echo '<option value="' . htmlspecialchars($u['IdUtilisateur']) . '">';
                                echo htmlspecialchars($u['Prenom'] . ' ' . $u['Nom']);
                                echo '</option>';
                            }
                        } catch (PDOException $e) {
                            echo '<option disabled>Erreur lors du chargement</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="sujet" class="form-label">Sujet</label>
                    <input type="text" class="form-control" id="sujet" name="sujet" required>
                </div>

                <div class="mb-3">
                    <label for="contenu" class="form-label">Contenu</label>
                    <textarea class="form-control" id="contenu" name="contenu" rows="6" required></textarea>
                </div>

                <button type="submit" class="btn btn-send btn-primary w-100">📤 Envoyer</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
