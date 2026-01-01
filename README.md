# 🍹 RecettesBoissons — Application Web MVC en PHP

> Application web développée en **PHP 8.2** suivant une architecture **MVC maison**, dédiée à l’exploration intelligente et à la gestion de recettes de boissons.

🌐 **Démo en ligne** : https://recettesboissons.kesug.com

---

## 🎯 Objectif du Projet

**RecettesBoissons** est un projet réalisé, avec pour objectif de :
- concevoir une **architecture MVC claire et maintenable**
- mettre en œuvre un **backend sécurisé en PHP natif**
- proposer une **expérience utilisateur fluide** grâce à l’AJAX
- manipuler une **base de données relationnelle complexe**

---

## 🧠 Fonctionnalités Principales

### 🔍 Recherche Intelligente de Recettes (AJAX)
- Recherche dynamique basée sur les ingrédients
- Algorithme de scoring prenant en compte :
  - le taux de correspondance des ingrédients
  - la couverture complète d’une recette
- Prise en compte de la hiérarchie des aliments  
  *(ex : une recherche sur “Jus de fruit” inclut automatiquement ses sous-catégories)*

> 🔎 **Cette fonctionnalité a été développée par Xiao Qin.**

---

### 🌳 Navigation Hiérarchique & Breadcrumb
- Arborescence sémantique de 239 aliments
- Breadcrumb dynamique récursif  
  *(Aliment > Fruit > Agrume > Orange)*
- Affichage automatique des recettes liées à un aliment et à ses descendants

---

### ⭐ Gestion des Favoris
- **Utilisateur invité**
  - Stockage des favoris via `localStorage`
- **Utilisateur authentifié**
  - Stockage persistant en base de données MySQL
- Synchronisation automatique des favoris lors de la connexion
- Interface réactive avec AJAX (sans rechargement de page)

---

## 🏗️ Architecture Technique

### MVC Maison (PHP Natif)
- **Front Controller** : `index.php`
- **Router dynamique** basé sur `?page=X&action=Y`
- **Contrôleurs** responsables de la logique applicative
- **Modèles** pour l’accès aux données et la logique métier
- **Vues** modulaires avec layouts (Header / Footer)

---

### Base de Données
- MySQL 8.0
- Accès via **PDO**
- Utilisation systématique de **requêtes préparées**
- Connexion centralisée via le **pattern Singleton**

---

## 🔐 Sécurité & Bonnes Pratiques
- Hash des mots de passe avec `password_hash()` / `password_verify()`
- Validation des données :
  - côté client (JavaScript)
  - côté serveur (PHP)
- Protection contre les injections SQL
- Gestion propre des erreurs et des ressources manquantes

---

## 🛠️ Stack Technique

- **Backend** : PHP 8.2
- **Frontend** : HTML5, CSS3, JavaScript (Fetch API / AJAX)
- **Base de données** : MySQL 8.0
- **Architecture** : MVC
- **Outils** : Git, GitHub, XAMPP

---

## 📂 Structure du Projet

```text
.
├── app/
│   ├── controllers/  # Recipe, User, Favorite, Search
│   ├── models/       # Logique métier et accès aux données
│   └── views/        # Templates et layouts
├── config/           # Configuration MySQL
├── core/             # Router, Controller abstrait, Database (Singleton)
├── public/           # CSS, JS, Images
├── install.php       # Script d’installation
└── index.php         # Front Controller
