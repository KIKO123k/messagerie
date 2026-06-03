<?php
// Vérifier que la session est démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="boite_reception.php">📧 Messagerie Interne</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="boite_reception.php">📨 Boîte de réception</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="envoie.php">✉️ Envoyer un message</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="boite_envoie.php">📤 Messages Envoyés</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profil.php">👤 Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="deconnexion.php">🚪 Se déconnecter</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
