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
$utilisateur = null;

// Récupérer les informations de l'utilisateur actuel
try {
    $stmt = $pdo->prepare('SELECT IdUtilisateur, Nom, Prenom, Email, Photo FROM Utilisateurs WHERE IdUtilisateur = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $utilisateur = $stmt->fetch();
} catch (PDOException $e) {
    $message_erreur = 'Erreur lors du chargement du profil.';
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($nom) || empty($prenom) || empty($email)) {
        $message_erreur = 'Veuillez remplir tous les champs.';
    } else {
        try {
            // Mettre à jour les informations
            $nomPhoto = $utilisateur['Photo'];

            // Traiter l'upload de la nouvelle photo si fournie
            if (!empty($_FILES['photo']['name'])) {
                $fichier = $_FILES['photo'];
                $typesMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $tailleMax = 5 * 1024 * 1024; // 5 MB

                if (!in_array($fichier['type'], $typesMime)) {
                    $message_erreur = 'Le format de l\'image n\'est pas valide. Utilisez JPEG, PNG, GIF ou WebP.';
                } elseif ($fichier['size'] > $tailleMax) {
                    $message_erreur = 'L\'image est trop volumineux (max 5 MB).';
                } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {
                    $message_erreur = 'Erreur lors de l\'upload de l\'image.';
                } else {
                    // Créer le dossier photos s'il n'existe pas
                    if (!is_dir('photos')) {
                        mkdir('photos', 0755, true);
                    }

                    // Supprimer l'ancienne photo si elle n'est pas par défaut
                    if ($utilisateur['Photo'] !== 'default.png' && file_exists('photos/' . $utilisateur['Photo'])) {
                        unlink('photos/' . $utilisateur['Photo']);
                    }

                    // Générer un nom de fichier unique
                    $extension = pathinfo($fichier['name'], PATHINFO_EXTENSION);
                    $nomPhoto = uniqid('user_') . '.' . $extension;
                    $cheminPhoto = 'photos/' . $nomPhoto;

                    if (!move_uploaded_file($fichier['tmp_name'], $cheminPhoto)) {
                        $message_erreur = 'Erreur lors de la sauvegarde de l\'image.';
                    }
                }
            }

            if (empty($message_erreur)) {
                $stmt = $pdo->prepare('
                    UPDATE Utilisateurs
                    SET Nom = ?, Prenom = ?, Email = ?, Photo = ?
                    WHERE IdUtilisateur = ?
                ');
                $stmt->execute([$nom, $prenom, $email, $nomPhoto, $_SESSION['user_id']]);

                $_SESSION['nom'] = $nom;
                $_SESSION['prenom'] = $prenom;

                $message_succes = '✅ Profil mis à jour avec succès !';

                $stmt = $pdo->prepare('SELECT IdUtilisateur, Nom, Prenom, Email, Photo FROM Utilisateurs WHERE IdUtilisateur = ?');
                $stmt->execute([$_SESSION['user_id']]);
                $utilisateur = $stmt->fetch();
            }
        } catch (PDOException $e) {
            $message_erreur = 'Erreur lors de la mise à jour du profil : ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Messagerie Interne</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .profile-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 20px;
            max-width: 600px;
        }
        .profile-container h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
        }
        .profile-photo {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-photo img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-update {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px;
            font-weight: 600;
        }
        .btn-update:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="profile-container">
            <h2>👤 Mon Profil</h2>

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

            <?php if ($utilisateur): ?>
                <div class="profile-photo">
                    <img src="<?= !empty($utilisateur['Photo']) && file_exists('photos/' . $utilisateur['Photo']) ? 'photos/' . htmlspecialchars($utilisateur['Photo']) : 'https://via.placeholder.com/150?text=No+Photo' ?>" alt="Photo de profil">
                </div>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($utilisateur['Nom']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($utilisateur['Prenom']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($utilisateur['Email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Changer la photo de profil</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF ou WebP (max 5 MB)</small>
                    </div>

                    <button type="submit" class="btn btn-update btn-primary w-100">💾 Mettre à jour</button>
                </form>
            <?php else: ?>
                <div class="alert alert-danger">
                    Erreur lors du chargement du profil. Veuillez vous reconnecter.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
