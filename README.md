# 🍹 RecettesBoissons

Application web développée en PHP 8.2 suivant une architecture MVC propriétaire, dédiée à l'exploration intelligente et à la gestion de recettes de boissons.

🌐 **Démo en ligne** : [https://recettesboissons.kesug.com](https://recettesboissons.kesug.com)

---

## 🎯 Objectif du Projet

RecettesBoissons est un projet conçu pour démontrer la maîtrise du cycle complet de développement web :

- Conception d'une architecture MVC claire et robuste (sans framework externe)
- Mise en œuvre d'un Backend sécurisé en PHP natif
- Optimisation de l'Expérience Utilisateur (UX) via AJAX et un design responsive
- Manipulation de structures de données relationnelles complexes (hiérarchie d'aliments)

---

## 🧠 Fonctionnalités Clés

### 🌳 Navigation Hiérarchique & Breadcrumb

- Arborescence sémantique de **239 aliments interconnectés**
- Breadcrumb dynamique récursif (ex: Aliment > Fruit > Agrume > Orange)
- **Héritage automatique** : affichage des recettes liées à un aliment et à l'ensemble de ses descendants

### ⭐ Gestion intelligente des Favoris

**Système Hybride :**
- **Mode Invité** : Stockage via `localStorage` (persistance côté client)
- **Mode Connecté** : Persistance en base de données MySQL
- **Synchronisation automatique** : Migration transparente des favoris locaux vers le compte utilisateur lors de la connexion
- **Interface Réactive** : Ajout/Suppression via l'API Fetch (sans rechargement de page)

### 🔍 Moteur de Recherche Avancé


- Recherche dynamique par inclusion ou exclusion d'ingrédients
- **Algorithme de Scoring** : Calcul de pertinence basé sur le taux de correspondance et la couverture de la recette
- **Extension sémantique** : une recherche sur "Jus de fruit" inclut automatiquement toutes ses sous-catégories

### 👤 Gestion du Profil & Sécurité

- Espace personnel permettant la modification complète des informations (Nom, Prénom, Ville, Sexe, etc.)
- **Validation asynchrone** : Vérification en temps réel de l'unicité du login via AJAX
- **Robustesse** : Gestion des erreurs serveur avec redirection contextuelle et maintien automatique du mode édition en cas d'échec de validation

---

## 🏗️ Architecture Technique

### MVC "Custom" (PHP Natif)

- **Front Controller** : Point d'entrée unique via `index.php`
- **Router Dynamique** : Analyse des paramètres `?page=X&action=Y` pour l'instanciation des contrôleurs
- **Modèles** : Abstraction de la logique métier et accès PDO
- **Vues Modulaires** : Système de templates avec injection de layouts (Header/Footer/Modales)

### Base de Données

- MySQL 8.0 avec accès via PDO
- Implémentation du Pattern **Singleton** pour la gestion centralisée de la connexion
- Protection systématique contre les injections SQL grâce aux **requêtes préparées**

---

## 🛠️ Stack Technique

| Composant | Technologie |
|-----------|-------------|
| **Backend** | PHP 8.2 (Natif) |
| **Frontend** | HTML5, CSS3 (Flexbox/Grid), JavaScript (Fetch API / Vanilla JS) |
| **Base de données** | MySQL 8.0 |
| **Environnement** | XAMPP / Git |

---

## 📂 Structure du Projet

```
.
├── app/
│   ├── controllers/  # Logique de contrôle (Recipe, User, Favorite...)
│   ├── models/       # Logique métier et accès aux données (PDO)
│   └── views/        # Templates et Layouts HTML
├── config/           # Paramètres de configuration (Database)
├── core/             # Noyau : Router, Controller abstrait, Singleton Database
├── public/           # Ressources publiques (CSS, JS, Photos des cocktails)
├── install.php       # Script d'installation automatisé (Tables + Données)
└── index.php         # Front Controller principal
```

---

## 🚀 Installation

### 1. Clonage

```bash
git clone https://github.com/Ousmane29-maker/recettes-boissons.git
cd recettes-boissons
```

### 2. Configuration

**Créer une base de données MySQL** (ex: `drinks_db`)

**Créer le fichier** `config/database.php` :

```php
<?php
return [
    'host' => 'localhost',
    'dbname' => 'drinks_db',
    'user' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];
```

### 3. Initialisation

Exécuter le script d'installation dans votre navigateur :

```
http://localhost/recettes-boissons/install.php
```

Ce script génère automatiquement les tables et importe les données initiales.

---

## 👥 Équipe de Développement

### Ousmane DIA — Lead Developer

- Conception de l'architecture MVC globale et du Router
- Design de la base de données
- Mise en œuvre de la logique de recherche hiérarchique basée sur les ingrédients
- Système d'Authentification et sécurisation (hachage, sessions)
- Gestion complète et synchronisation des favoris (JS/PHP)
- Développement du module Profil utilisateur et de l'interface responsive

### Xiao QIN 

- Développement de la recherche avancée et l'algorithme de scoring

---

## 📄 Licence

Projet académique — Libre de modification et d'utilisation.