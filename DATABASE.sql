-- Création de la base de données
CREATE DATABASE IF NOT EXISTS messagerie;
USE messagerie;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    IdUtilisateur INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Prenom VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE,
    MotDePasse VARCHAR(255) NOT NULL,
    Photo VARCHAR(255) DEFAULT 'default.png',
    DateCreation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des messages
CREATE TABLE IF NOT EXISTS messages (
    IdMessage INT PRIMARY KEY AUTO_INCREMENT,
    IdExpediteur INT NOT NULL,
    IdDestinataire INT NOT NULL,
    Objet VARCHAR(200) NOT NULL,
    Message LONGTEXT NOT NULL,
    DateEnvoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (IdExpediteur) REFERENCES utilisateurs(IdUtilisateur) ON DELETE CASCADE,
    FOREIGN KEY (IdDestinataire) REFERENCES utilisateurs(IdUtilisateur) ON DELETE CASCADE
);

-- Créer un index sur les colonnes de jointure pour les performances
CREATE INDEX idx_messages_expediteur ON messages(IdExpediteur);
CREATE INDEX idx_messages_destinataire ON messages(IdDestinataire);

-- Données de test (optionnel)
-- User de test avec email nider.adam@gmail.com et mot de passe azerty (en texte brut pour compatibilité)
INSERT INTO utilisateurs (Nom, Prenom, Email, MotDePasse, Photo) VALUES
('Nider', 'Adam', 'nider.adam@gmail.com', 'azerty', 'default.png'),
('Dupont', 'Marie', 'marie.dupont@gmail.com', '$2y$10$example_hash', 'default.png'),
('Martin', 'Jean', 'jean.martin@gmail.com', '$2y$10$example_hash', 'default.png');
