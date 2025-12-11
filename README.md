# Laravel DB Studio 🗄️

Un gestionnaire de base de données moderne et élégant pour Laravel avec une interface utilisateur intuitive.

![Laravel DB Studio](https://img.shields.io/badge/Laravel-10%2B-red)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)
![License](https://img.shields.io/badge/license-MIT-green)

## ✨ Fonctionnalités

- 📊 **Visualisation des tables** - Liste toutes vos tables avec nombre de lignes et colonnes
- 🔍 **Recherche avancée** - Recherche dans toutes les colonnes d'une table
- ✏️ **CRUD complet** - Créer, lire, modifier et supprimer des données
- 🎯 **Structure détaillée** - Affiche les colonnes, types, indexes et clés étrangères
- 💻 **Éditeur SQL** - Exécutez vos propres requêtes SELECT
- 🎨 **Interface moderne** - Design épuré avec Tailwind CSS et Vue.js 3
- ⚡ **Performance** - Pagination intelligente et chargement rapide
- 🔒 **Sécurité** - Middleware personnalisable et protection CSRF

## 📦 Installation

### 1. Installer via Composer

```bash
composer require oulagang/laravel-db-studio
```

### 2. Publier la configuration (optionnel)

```bash
php artisan vendor:publish --tag=db-studio-config
```

### 3. Accéder à l'interface

Visitez `http://votre-app.test/db-studio` dans votre navigateur.

## ⚙️ Configuration

Le fichier de configuration `config/db-studio.php` vous permet de personnaliser le comportement :

```php
return [
    // Activer/désactiver DB Studio
    'enabled' => env('DB_STUDIO_ENABLED', true),
    
    // Middleware à appliquer
    'middleware' => ['web'],
    
    // Tables à exclure
    'excluded_tables' => [
        'migrations',
        'password_resets',
    ],
    
    // Permissions
    'allow_edit' => env('DB_STUDIO_ALLOW_EDIT', true),
    'allow_delete' => env('DB_STUDIO_ALLOW_DELETE', true),
    'allow_custom_queries' => env('DB_STUDIO_ALLOW_QUERIES', true),
    
    // Pagination
    'per_page' => 50,
    
    // Thème
    'theme' => env('DB_STUDIO_THEME', 'auto'),
];
```

## 🔒 Sécurité en Production

**IMPORTANT:** Ne laissez jamais DB Studio accessible en production sans authentification !

### Option 1: Désactiver en production

Dans votre `.env` :

```env
DB_STUDIO_ENABLED=false
```

### Option 2: Protéger par authentification

Modifiez le middleware dans `config/db-studio.php` :

```php
'middleware' => ['web', 'auth', 'admin'],
```

### Option 3: Restreindre par IP

```php
// Dans routes/web.php ou dans le middleware
Route::group([
    'prefix' => 'db-studio',
    'middleware' => function ($request, $next) {
        if (!in_array($request->ip(), ['127.0.0.1', 'votre-ip'])) {
            abort(403);
        }
        return $next($request);
    },
], function () {
    // ...
});
```

## 🎯 Utilisation

### Interface Web

1. **Sélectionner une table** - Cliquez sur une table dans la sidebar
2. **Rechercher** - Utilisez la barre de recherche pour filtrer les données
3. **Trier** - Cliquez sur les en-têtes de colonnes pour trier
4. **Créer** - Bouton "Nouvelle ligne" pour ajouter des données
5. **Modifier** - Icône crayon sur chaque ligne
6. **Supprimer** - Icône corbeille (confirmation demandée)
7. **SQL Query** - Bouton "SQL Query" pour exécuter des requêtes personnalisées

### API Endpoints

Le package expose également des endpoints API pour une intégration personnalisée :

```php
GET    /db-studio/api/tables                          // Liste des tables
GET    /db-studio/api/tables/{table}/structure        // Structure d'une table
GET    /db-studio/api/tables/{table}/data             // Données avec pagination
GET    /db-studio/api/tables/{table}/rows/{id}        // Une ligne spécifique
POST   /db-studio/api/tables/{table}/rows             // Créer une ligne
PUT    /db-studio/api/tables/{table}/rows/{id}        // Modifier une ligne
DELETE /db-studio/api/tables/{table}/rows/{id}        // Supprimer une ligne
POST   /db-studio/api/query                           // Exécuter une requête SQL
```

## 🏗️ Architecture

```
src/
├── config/
│   └── db-studio.php              # Configuration
├── Http/
│   ├── Controllers/
│   │   └── DBStudioController.php # Contrôleur principal
│   └── Middleware/
│       └── AuthorizeDbStudio.php  # Sécurité
├── resources/
│   └── views/
│       └── index.blade.php        # Interface Vue.js 3
├── routes/
│   └── web.php                    # Routes
├── Services/
│   └── DatabaseService.php        # Logique métier
└── DbStudioServiceProvider.php    # Service provider
```

## 🛠️ Technologies utilisées

- **Backend:** Laravel 10+, PHP 8.1+
- **Frontend:** Vue.js 3, Tailwind CSS
- **Icons:** Font Awesome 6
- **Base de données:** MySQL, PostgreSQL, SQLite

## 📝 Roadmap

- [ ] Support pour plus de types de colonnes (JSON, BLOB, etc.)
- [ ] Export de données (CSV, SQL, JSON)
- [ ] Import de données
- [ ] Historique des requêtes
- [ ] Mode sombre/clair
- [ ] Relations entre tables visualisées
- [ ] Générateur de requêtes visuelles
- [ ] Support multi-connexions

## 🤝 Contributing

Les contributions sont les bienvenues ! N'hésitez pas à :

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 License

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 👤 Auteur

**Oulagang**

- GitHub: [@oulagang](https://github.com/oulagang)

## ⭐ Support

Si ce projet vous a été utile, n'hésitez pas à lui donner une étoile sur GitHub !

---

**Note:** Ce package est destiné au développement. Assurez-vous de le sécuriser correctement avant toute utilisation en production.

