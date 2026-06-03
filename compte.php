<?php
session_start();

// Si l'utilisateur est déjà connecté, le rediriger
if (isset($_SESSION['user_id'])) {
    header('Location: boite_reception.php');
    exit();
}

require_once 'connexion.php';

$message_erreur = '';
$message_succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motdepasse = $_POST['motdepasse'] ?? '';
    $motdepasse_confirm = $_POST['motdepasse_confirm'] ?? '';

    // Validations
    if (empty($nom) || empty($prenom) || empty($email) || empty($motdepasse) || empty($motdepasse_confirm)) {
        $message_erreur = 'Veuillez remplir tous les champs.';
    } elseif ($motdepasse !== $motdepasse_confirm) {
        $message_erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($motdepasse) < 6) {
        $message_erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT IdUtilisateur FROM Utilisateurs WHERE Email = ?');
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $message_erreur = 'Cet email est déjà utilisé.';
            } else {
                // Traiter l'upload de la photo
                $nomPhoto = 'default.png';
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
                        INSERT INTO Utilisateurs (Nom, Prenom, Email, MotDePasse, Photo)
                        VALUES (?, ?, ?, ?, ?)
                    ');
                    $stmt->execute([$nom, $prenom, $email, $motdepasse, $nomPhoto]);

                    $message_succes = 'Compte créé avec succès ! Redirection vers la connexion...';
                    // Redirection après 2 secondes
                    header('Refresh: 2; url=index.php');
                }
            }
        } catch (PDOException $e) {
            $message_erreur = 'Erreur lors de la création du compte : ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte - Messagerie Interne</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .signup-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 500px;
            margin: 0 auto;
        }
        .signup-container h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-signup {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px;
            font-weight: 600;
        }
        .btn-signup:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h1>📝 Créer un compte</h1>

        <?php if (!empty($message_erreur)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message_erreur) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($message_succes)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message_succes) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>

            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="motdepasse" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="motdepasse" name="motdepasse" required>
                <small class="text-muted">Au moins 6 caractères</small>
            </div>

            <div class="mb-3">
                <label for="motdepasse_confirm" class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" id="motdepasse_confirm" name="motdepasse_confirm" required>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Photo de profil (optionnel)</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                <small class="text-muted">JPG, PNG, GIF ou WebP (max 5 MB)</small>
            </div>

            <button type="submit" class="btn btn-signup btn-primary w-100 mb-3">Créer mon compte</button>
        </form>

        <div class="login-link">
            Vous avez déjà un compte ? <a href="index.php">Se connecter</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
