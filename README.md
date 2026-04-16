# Système d'Authentification Sécurisé en PHP 🔐

Ce projet est un système d'authentification complet (Inscription, Connexion, Espace Membre) développé en PHP natif. Il met en avant les bonnes pratiques de sécurité modernes, notamment l'utilisation de **PDO** pour éviter les injections SQL et de **BCrypt** pour le hachage des mots de passe.

## 🚀 Fonctionnalités
- **Inscription utilisateur :** Création de compte avec vérification de la confirmation du mot de passe et contrôle des doublons (login unique).
- **Connexion sécurisée :** Vérification des identifiants avec `password_verify()`.
- **Gestion des sessions :** Espace privé accessible uniquement aux utilisateurs connectés.
- **Déconnexion :** Destruction propre et sécurisée de la session (`session_destroy()`).

## 📸 Screenshots

### Inscription
![Page d'Inscription](tpsesion/assets/inscrit.png)

### Connexion
![Page de Connexion](tpsesion/assets/login.png)

### Espace Membre
![Espace Membre](tpsesion/assets/loginsucces.png)

## 🛠️ Technologies utilisées
- **Backend :** PHP 8+
- **Base de données :** MySQL / xampp
- **Interface :** HTML, CSS

## 📁 Structure du Projet
```
tpsesion/
├── assets/
│   ├── inscrit.png          # Capture d'écran de la page d'inscription
│   ├── login.png            # Capture d'écran de la page de connexion
│   └── loginsucces.png      # Capture d'écran de l'espace membre
├── comende sql.txt          # Commandes SQL pour créer la base de données
├── connexion.php            # Page de connexion utilisateur
├── deconnexion.php          # Script de déconnexion
├── inscription.php          # Page d'inscription utilisateur
├── login.php                # Alias ou redirection vers connexion.php
├── session.php              # Page de l'espace membre (session active)
├── style.css                # Feuille de style CSS
└── README.md                # Ce fichier
```

## 🔒 Sécurité mise en place
1. **Requêtes préparées (PDO) :** Prévention contre les injections SQL.
2. **Hachage BCrypt :** Utilisation de `password_hash()` avec `PASSWORD_DEFAULT`. La base de données stocke des hachages de 60 caractères (VARCHAR 255).
3. **Protection XSS :** Utilisation de `htmlspecialchars()` lors de l'affichage des données entrées par l'utilisateur.

## 📋 Prérequis
- **Serveur Web :** Apache (via XAMPP/WAMP)
- **PHP :** Version 8.0 ou supérieure
- **Base de données :** MySQL / MariaDB
- **Navigateur Web :** Chrome, Firefox, Edge, etc.

## ⚙️ Installation & Configuration

1. **Clonez ce dépôt** dans votre dossier de serveur local (ex: `htdocs` pour XAMPP) :
   ```bash
   git clone https://github.com/OussEmabouchahwa/php-secure-auth.git
   ```

2. **Démarrez XAMPP/WAMP** et assurez-vous que Apache et MySQL sont actifs.

3. **Créez la base de données :**
   - Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
   - Créez une nouvelle base de données nommée `tpsesion`
   - Importez le fichier SQL fourni (`comende sql.txt`) ou exécutez les commandes SQL pour créer la table utilisateurs.

4. **Configurez la connexion à la base de données :**
   - Ouvrez `connexion.php` et vérifiez/modifiez les paramètres de connexion si nécessaire.

5. **Accédez à l'application :**
   - Ouvrez votre navigateur et allez à `http://localhost/tpsesion`
   - Commencez par l'inscription ou la connexion.

## 📖 Utilisation
- **Inscription :** Créez un compte utilisateur.
- **Connexion :** Connectez-vous avec vos identifiants.
- **Session :** Accédez à l'espace membre après connexion.
- **Déconnexion :** Déconnectez-vous pour terminer la session.

## 🤝 Contribution
Les contributions sont les bienvenues ! Veuillez suivre ces étapes :
1. Forkez le projet
2. Créez une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Commitez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Pushez vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📄 Licence
Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.
