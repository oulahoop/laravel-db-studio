# Guide de démarrage rapide - Laravel DB Studio

## 🚀 Installation rapide

### 1. Installation du package

```bash
composer require oulagang/laravel-db-studio
```

Le package s'auto-enregistre grâce à la découverte automatique de Laravel.

### 2. Accès à l'interface

Visitez : `http://votre-application.test/db-studio`

C'est tout ! Aucune configuration supplémentaire n'est nécessaire.

---

## 🎯 Exemples d'utilisation

### Exemple 1: Mode développement (par défaut)

Accès complet à toutes les fonctionnalités :

```env
DB_STUDIO_ENABLED=true
DB_STUDIO_ALLOW_EDIT=true
DB_STUDIO_ALLOW_DELETE=true
DB_STUDIO_ALLOW_QUERIES=true
```

### Exemple 2: Mode lecture seule

Pour consulter les données sans risque de modification :

```php
// config/db-studio.php
return [
    'enabled' => true,
    'allow_edit' => false,
    'allow_delete' => false,
    'allow_custom_queries' => false,
];
```

### Exemple 3: Sécurisation en production

#### Option A: Désactiver complètement

```env
# .env.production
DB_STUDIO_ENABLED=false
```

#### Option B: Protection par authentification

```php
// config/db-studio.php
return [
    'enabled' => env('APP_ENV') !== 'production',
    'middleware' => ['web', 'auth', 'can:access-db-studio'],
];
```

Et dans votre `AuthServiceProvider` :

```php
Gate::define('access-db-studio', function ($user) {
    return in_array($user->email, [
        'admin@example.com',
        'dev@example.com',
    ]);
});
```

#### Option C: Protection par IP

```php
// app/Http/Middleware/RestrictDbStudioAccess.php
<?php

namespace App\Http\Middleware;

use Closure;

class RestrictDbStudioAccess
{
    public function handle($request, Closure $next)
    {
        $allowedIps = ['127.0.0.1', '::1', 'votre-ip-bureau'];
        
        if (!in_array($request->ip(), $allowedIps)) {
            abort(403, 'Access denied');
        }
        
        return $next($request);
    }
}
```

```php
// config/db-studio.php
return [
    'middleware' => ['web', \App\Http\Middleware\RestrictDbStudioAccess::class],
];
```

---

## 📚 Cas d'usage avancés

### 1. Exclure des tables sensibles

```php
// config/db-studio.php
return [
    'excluded_tables' => [
        'migrations',
        'password_resets',
        'sessions',
        'oauth_clients',
        'oauth_access_tokens',
    ],
];
```

### 2. Personnalisation de la pagination

```php
// config/db-studio.php
return [
    'per_page' => 100, // Afficher 100 lignes par page
];
```

### 3. Utilisation programmatique du service

```php
use DbStudio\Services\DatabaseService;

class YourController
{
    public function example(DatabaseService $dbService)
    {
        // Récupérer toutes les tables
        $tables = $dbService->getTables();
        
        // Récupérer la structure d'une table
        $structure = $dbService->getTableStructure('users');
        
        // Récupérer des données avec pagination
        $data = $dbService->getTableData(
            table: 'users',
            page: 1,
            perPage: 50,
            search: 'john',
            orderBy: 'created_at',
            orderDirection: 'desc'
        );
        
        // Créer une ligne
        $id = $dbService->insertRow('posts', [
            'title' => 'Mon article',
            'content' => 'Contenu...',
        ]);
        
        // Mettre à jour une ligne
        $dbService->updateRow('posts', $id, [
            'title' => 'Nouveau titre',
        ]);
        
        // Supprimer une ligne
        $dbService->deleteRow('posts', $id);
    }
}
```

### 4. Intégration avec l'API

Vous pouvez utiliser les endpoints API directement :

```javascript
// Exemple avec fetch
async function fetchTables() {
    const response = await fetch('/db-studio/api/tables');
    const data = await response.json();
    console.log(data);
}

// Créer une ligne
async function createUser(userData) {
    const response = await fetch('/db-studio/api/tables/users/rows', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(userData),
    });
    return await response.json();
}
```

---

## 🔍 Fonctionnalités détaillées

### Interface utilisateur

1. **Liste des tables (Sidebar)**
   - Affiche toutes les tables de votre base de données
   - Indique le nombre de lignes et colonnes pour chaque table
   - Barre de recherche pour filtrer les tables

2. **Vue de la table**
   - Affichage en grille avec colonnes triables
   - Icônes pour identifier les clés primaires et champs obligatoires
   - Pagination automatique
   - Recherche globale dans toutes les colonnes

3. **Formulaire d'édition**
   - Interface intuitive pour créer/modifier des lignes
   - Types de champs adaptés automatiquement
   - Validation des champs obligatoires

4. **Éditeur SQL**
   - Exécution de requêtes SELECT personnalisées
   - Affichage des résultats en JSON formaté
   - Sécurité : seules les requêtes SELECT sont autorisées

### Sécurité intégrée

- Protection CSRF automatique
- Validation des entrées
- Échappement des requêtes SQL (protection contre les injections)
- Middleware personnalisable
- Mode lecture seule disponible

---

## 🎨 Personnalisation de l'interface

### Publier les vues

```bash
php artisan vendor:publish --tag=db-studio-views
```

Les vues seront copiées dans `resources/views/vendor/db-studio/` et vous pourrez les personnaliser.

### Exemple de customisation

```blade
{{-- resources/views/vendor/db-studio/index.blade.php --}}

<!-- Ajouter votre propre header -->
<div class="custom-header">
    <img src="/logo.png" alt="Logo">
</div>

<!-- Le reste du contenu original -->
...
```

---

## 🐛 Dépannage

### Problème : Page blanche

**Solution :** Vérifiez que le package est bien installé :

```bash
composer show oulagang/laravel-db-studio
```

### Problème : Erreur 404

**Solution :** Nettoyez le cache des routes :

```bash
php artisan route:clear
php artisan config:clear
```

### Problème : Tables ne s'affichent pas

**Solution :** Vérifiez votre connexion à la base de données dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=votre_base
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

### Problème : Erreur de permission

**Solution :** Ajustez les middlewares dans la configuration :

```php
// config/db-studio.php
return [
    'middleware' => ['web'], // Retirez 'auth' si nécessaire en dev
];
```

---

## 💡 Bonnes pratiques

### ✅ À faire

- ✅ Utiliser DB Studio uniquement en développement
- ✅ Protéger l'accès avec authentification en staging
- ✅ Désactiver complètement en production
- ✅ Exclure les tables sensibles
- ✅ Faire des sauvegardes régulières

### ❌ À ne pas faire

- ❌ Laisser accessible publiquement
- ❌ Utiliser en production sans authentification
- ❌ Donner accès à des utilisateurs non techniques
- ❌ Modifier les données de production directement
- ❌ Négliger les sauvegardes

---

## 🤝 Support

- **Documentation :** [README.md](README.md)
- **Issues :** [GitHub Issues](https://github.com/oulagang/laravel-db-studio/issues)
- **Discussions :** [GitHub Discussions](https://github.com/oulagang/laravel-db-studio/discussions)

---

**Profitez de Laravel DB Studio ! 🎉**

