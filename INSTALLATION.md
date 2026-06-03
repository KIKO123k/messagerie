# 🚀 DÉMARRAGE RAPIDE - Messagerie Interne

## ✅ Étape 1 : Importer la base de données

### Via phpMyAdmin (GUI recommandée)
1. Ouvrez http://localhost/phpmyadmin
2. Cliquez sur **"Nouvelle"** pour créer une nouvelle base
3. Nommez-la `messagerie` et cliquez **"Créer"**
4. Allez dans l'onglet **"SQL"**
5. Copiez-collez le contenu du fichier `DATABASE.sql` (dans le dossier messagerie)
6. Cliquez **"Exécuter"**

### Via terminal MySQL
```bash
mysql -u root < DATABASE.sql
```

---

## ✅ Étape 2 : Vérifier l'installation

Accédez à : **http://localhost/messagerie/**

Vous devriez voir la page de connexion.

---

## ✅ Étape 3 : Se connecter avec le compte de test

- **Email :** `nider.adam@gmail.com`
- **Mot de passe :** `azerty`

---

## 📁 Structure des fichiers créés

| Fichier | Description |
|---------|-------------|
| `connexion.php` | Configuration PDO MySQL |
| `index.php` | Page de connexion |
| `compte.php` | Création de compte + upload photo |
| `menu.php` | Barre de navigation (incluse dans chaque page) |
| `boite_reception.php` | Messages reçus |
| `boite_envoie.php` | Messages envoyés |
| `envoie.php` | Rédiger et envoyer un message |
| `profil.php` | Modifier le profil + photo |
| `deconnexion.php` | Déconnexion |
| `DATABASE.sql` | Script SQL (tables + données test) |
| `photos/` | Dossier uploads (créé automatiquement) |

---

## 🔐 Sécurité implémentée

- ✅ Requêtes préparées PDO (injection SQL)
- ✅ Hash bcrypt des mots de passe
- ✅ Sessions PHP
- ✅ Validation des uploads
- ✅ Échappement HTML
- ✅ Vérification d'authentification

---

## 🎨 Design

- Bootstrap 5
- Formulaires encadrés épurés
- Tableaux avec filtres et tri
- Navigation responsive
- Couleurs cohérentes (gradient violet/bleu)

---

## ⚙️ Configuration MySQL par défaut

Si la connexion échoue, vérifiez dans `connexion.php` :
```php
'mysql:host=localhost;dbname=messagerie;charset=utf8mb4'
'root'  // Utilisateur (default XAMPP)
''      // Mot de passe (vide par défaut)
```

---

## ✨ Fonctionnalités complètes

- ✅ Authentification utilisateurs
- ✅ Création de compte
- ✅ Upload de photo de profil
- ✅ Envoi de messages
- ✅ Réception de messages
- ✅ Historique (messages envoyés/reçus)
- ✅ Modification du profil
- ✅ Déconnexion

---

**Prêt à tester ? 🚀**
