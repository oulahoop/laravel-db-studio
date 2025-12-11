# Architecture de Laravel DB Studio 🏗️

## Vue d'ensemble

Laravel DB Studio suit une architecture MVC moderne avec une séparation claire entre le backend (Laravel) et le frontend (Vue.js 3).

```
┌─────────────────────────────────────────────────────────┐
│                    NAVIGATEUR                           │
│  ┌───────────────────────────────────────────────────┐  │
│  │         Vue.js 3 Application (SPA)                │  │
│  │  - Gestion de l'état                              │  │
│  │  - Interface utilisateur réactive                 │  │
│  │  - Communication avec l'API REST                  │  │
│  └───────────────────────────────────────────────────┘  │
└──────────────────────┬──────────────────────────────────┘
                       │ HTTP/JSON
                       ▼
┌─────────────────────────────────────────────────────────┐
│                 LARAVEL BACKEND                         │
│  ┌───────────────────────────────────────────────────┐  │
│  │              Routes (web.php)                     │  │
│  │  - Route principale : /db-studio                  │  │
│  │  - Routes API : /db-studio/api/*                  │  │
│  └─────────────────────┬─────────────────────────────┘  │
│                        ▼                                │
│  ┌───────────────────────────────────────────────────┐  │
│  │           Middleware Layer                        │  │
│  │  - AuthorizeDbStudio                              │  │
│  │  - CSRF Protection                                │  │
│  │  - Custom middlewares                             │  │
│  └─────────────────────┬─────────────────────────────┘  │
│                        ▼                                │
│  ┌───────────────────────────────────────────────────┐  │
│  │        DBStudioController                         │  │
│  │  - index()         : Affiche la vue               │  │
│  │  - getTables()     : Liste des tables             │  │
│  │  - getTableData()  : Données paginées             │  │
│  │  - createRow()     : Création                     │  │
│  │  - updateRow()     : Modification                 │  │
│  │  - deleteRow()     : Suppression                  │  │
│  │  - executeQuery()  : Requêtes SQL                 │  │
│  └─────────────────────┬─────────────────────────────┘  │
│                        ▼                                │
│  ┌───────────────────────────────────────────────────┐  │
│  │         DatabaseService (Business Logic)          │  │
│  │  - Interactions avec la DB                        │  │
│  │  - Validation des données                         │  │
│  │  - Logique métier                                 │  │
│  └─────────────────────┬─────────────────────────────┘  │
│                        ▼                                │
│  ┌───────────────────────────────────────────────────┐  │
│  │       Laravel Query Builder / Schema              │  │
│  │  - DB::table()                                    │  │
│  │  - Schema::getColumns()                           │  │
│  │  - Protection contre les injections SQL           │  │
│  └─────────────────────┬─────────────────────────────┘  │
└────────────────────────┼─────────────────────────────────┘
                         ▼
              ┌─────────────────────┐
              │   BASE DE DONNÉES   │
              │  MySQL / PostgreSQL │
              │      / SQLite       │
              └─────────────────────┘
```

---

## 📁 Structure des fichiers

```
laravel-db-studio/
│
├── src/
│   ├── config/
│   │   └── db-studio.php              # Configuration centralisée
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── DBStudioController.php # Contrôleur REST API
│   │   │
│   │   └── Middleware/
│   │       └── AuthorizeDbStudio.php  # Sécurité et autorisations
│   │
│   ├── resources/
│   │   └── views/
│   │       └── index.blade.php        # SPA Vue.js 3
│   │
│   ├── routes/
│   │   └── web.php                    # Définition des routes
│   │
│   ├── Services/
│   │   └── DatabaseService.php        # Logique métier
│   │
│   └── DbStudioServiceProvider.php    # Enregistrement du package
│
├── composer.json                       # Dépendances PHP
├── README.md                           # Documentation principale
├── USAGE.md                            # Guide d'utilisation
├── ARCHITECTURE.md                     # Ce fichier
└── LICENSE                             # Licence MIT
```

---

## 🔧 Composants détaillés

### 1. Service Provider (`DbStudioServiceProvider.php`)

**Rôle :** Point d'entrée du package, enregistre tous les composants dans Laravel.

```php
public function register()
{
    // Fusion de la configuration
    $this->mergeConfigFrom(__DIR__.'/config/db-studio.php', 'db-studio');
    
    // Enregistrement du service comme singleton
    $this->app->singleton(DatabaseService::class, function ($app) {
        return new DatabaseService();
    });
}

public function boot()
{
    // Chargement des routes
    $this->loadRoutesFrom(__DIR__.'/routes/web.php');
    
    // Chargement des vues
    $this->loadViewsFrom(__DIR__.'/resources/views', 'db-studio');
    
    // Publication des assets
    $this->publishes([...]);
}
```

**Pourquoi cette approche ?**
- ✅ Découverte automatique dans Laravel 5.5+
- ✅ Configuration personnalisable
- ✅ Service réutilisable dans toute l'application

---

### 2. Configuration (`config/db-studio.php`)

**Rôle :** Point central pour toutes les options personnalisables.

```php
return [
    'enabled' => true,              // Activation du package
    'middleware' => ['web'],        // Middlewares à appliquer
    'excluded_tables' => [...],     // Tables à masquer
    'allow_edit' => true,           // Autorisations CRUD
    'per_page' => 50,               // Pagination
];
```

**Avantages :**
- ✅ Personnalisation sans toucher au code source
- ✅ Variables d'environnement supportées
- ✅ Publication via `vendor:publish`

---

### 3. Routes (`routes/web.php`)

**Rôle :** Définit tous les endpoints de l'application.

```php
Route::group(['prefix' => 'db-studio', 'middleware' => []], function () {
    // Interface web
    Route::get('/', [DBStudioController::class, 'index']);
    
    // API REST
    Route::prefix('api')->group(function () {
        Route::get('/tables', [DBStudioController::class, 'getTables']);
        Route::get('/tables/{table}/data', [DBStudioController::class, 'getTableData']);
        // ... autres routes CRUD
    });
});
```

**Architecture REST :**
- `GET` pour la lecture
- `POST` pour la création
- `PUT` pour la modification
- `DELETE` pour la suppression

---

### 4. Controller (`DBStudioController.php`)

**Rôle :** Couche de présentation, transforme les requêtes HTTP en réponses JSON.

```php
public function getTables()
{
    try {
        $tables = $this->databaseService->getTables();
        return response()->json(['success' => true, 'data' => $tables]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
```

**Responsabilités :**
- ✅ Validation des entrées (via Request)
- ✅ Appel des services métier
- ✅ Formatage des réponses JSON
- ✅ Gestion des erreurs

**Pourquoi séparer du service ?**
- Réutilisabilité du service dans d'autres contextes
- Tests plus faciles
- Respect du principe de responsabilité unique

---

### 5. Service (`DatabaseService.php`)

**Rôle :** Logique métier pure, interactions avec la base de données.

```php
class DatabaseService
{
    public function getTables(): array
    {
        // Détection automatique du driver (MySQL, PostgreSQL, SQLite)
        $driver = config('database.connections.{connection}.driver');
        
        // Récupération des tables selon le driver
        // ...
        
        // Enrichissement des données (nombre de lignes, colonnes)
        return collect($tables)->map(function ($tableName) {
            return [
                'name' => $tableName,
                'row_count' => DB::table($tableName)->count(),
                'columns' => count(Schema::getColumnListing($tableName)),
            ];
        })->toArray();
    }
}
```

**Méthodes clés :**
- `getTables()` : Liste toutes les tables
- `getTableStructure()` : Colonnes, types, nullable, etc.
- `getTableData()` : Données paginées avec recherche et tri
- `insertRow()`, `updateRow()`, `deleteRow()` : CRUD
- `executeQuery()` : Requêtes SQL sécurisées

**Sécurité :**
- ✅ Query Builder (protection contre SQL injection)
- ✅ Validation des types de colonnes
- ✅ Restrictions sur les requêtes SQL (SELECT uniquement)

---

### 6. Middleware (`AuthorizeDbStudio.php`)

**Rôle :** Contrôle d'accès et sécurité.

```php
public function handle(Request $request, Closure $next)
{
    if (!config('db-studio.enabled', true)) {
        abort(403, 'DB Studio is disabled');
    }
    
    // Vérifications d'authentification personnalisées
    // ...
    
    return $next($request);
}
```

**Utilisation :**
- Vérification de l'activation du package
- Authentification utilisateur
- Restriction par IP
- Vérification des permissions

---

### 7. Vue (`index.blade.php`)

**Rôle :** Application Vue.js 3 en Single Page Application.

#### Structure Vue.js

```javascript
createApp({
    data() {
        return {
            tables: [],              // Liste des tables
            selectedTable: null,     // Table active
            tableData: {},           // Données de la table
            tableStructure: {},      // Structure (colonnes, etc.)
            // ... autres états
        }
    },
    methods: {
        async fetchTables() { ... },
        async loadTableData() { ... },
        async saveRow() { ... },
        // ... autres méthodes
    },
    mounted() {
        this.fetchTables();
    }
}).mount('#app');
```

#### Composants de l'interface

1. **Header**
   - Titre de l'application
   - Bouton SQL Query
   - Bouton Refresh

2. **Sidebar (Gauche)**
   - Liste des tables
   - Barre de recherche
   - Compteurs de lignes/colonnes

3. **Main Content (Centre)**
   - Tableau de données
   - Barre de recherche
   - Pagination
   - Actions CRUD

4. **Modals**
   - Modal d'édition/création
   - Modal d'éditeur SQL

#### Technologies frontend

- **Vue.js 3** : Framework réactif (via CDN)
- **Tailwind CSS** : Styles modernes (via CDN)
- **Font Awesome** : Icônes (via CDN)

**Pourquoi via CDN ?**
- ✅ Pas de build step nécessaire
- ✅ Installation ultra-rapide
- ✅ Pas de dépendances npm
- ✅ Fonctionne out-of-the-box

---

## 🔄 Flux de données

### Exemple : Afficher les données d'une table

```
1. USER clicks on "users" table
   ↓
2. Vue.js: selectTable('users')
   ↓
3. HTTP GET /db-studio/api/tables/users/data?page=1&per_page=50
   ↓
4. Laravel Router → Middleware → DBStudioController::getTableData()
   ↓
5. DatabaseService::getTableData('users', 1, 50)
   ↓
6. Query Builder: DB::table('users')->skip(0)->take(50)->get()
   ↓
7. Database returns rows
   ↓
8. Service formats data with pagination info
   ↓
9. Controller returns JSON response
   ↓
10. Vue.js updates tableData state
   ↓
11. Interface displays data in table
```

### Exemple : Modifier une ligne

```
1. USER clicks edit button on row ID 5
   ↓
2. Vue.js: openEditModal(row)
   ↓
3. User modifies fields and clicks save
   ↓
4. HTTP PUT /db-studio/api/tables/users/rows/5
   Body: { name: "John Doe", email: "john@example.com" }
   ↓
5. Router → Middleware → DBStudioController::updateRow()
   ↓
6. DatabaseService::updateRow('users', 5, {...}, 'id')
   ↓
7. Query Builder: DB::table('users')->where('id', 5)->update({...})
   ↓
8. Database updates the row
   ↓
9. Controller returns success response
   ↓
10. Vue.js closes modal and reloads data
```

---

## 🔐 Sécurité

### Couches de protection

1. **Niveau Configuration**
   - Activation/désactivation globale
   - Permissions granulaires (edit, delete, queries)

2. **Niveau Middleware**
   - Vérification de l'activation
   - Authentification personnalisée
   - Restriction IP

3. **Niveau Service**
   - Validation des requêtes SQL (SELECT uniquement)
   - Query Builder (pas de raw queries dangereuses)
   - Échappement automatique des valeurs

4. **Niveau HTTP**
   - Protection CSRF automatique
   - Validation des types
   - Gestion des erreurs

### Bonnes pratiques implémentées

✅ **Pas de raw SQL** : Utilisation du Query Builder
✅ **CSRF Token** : Protection contre les attaques CSRF
✅ **Validation** : Vérification des inputs
✅ **Try-Catch** : Gestion des erreurs gracieuse
✅ **Configuration** : Désactivation facile en production

---

## 🚀 Performance

### Optimisations

1. **Pagination**
   - Chargement de 50 lignes maximum par défaut
   - Pagination côté serveur
   - Comptage optimisé

2. **Lazy Loading**
   - Structure chargée uniquement quand nécessaire
   - Données chargées à la demande

3. **Singleton Service**
   - Une seule instance du service dans le conteneur
   - Réutilisation des connexions

4. **Indexation**
   - Utilisation des index existants pour le tri
   - Requêtes optimisées

---

## 🧪 Extensibilité

### Points d'extension

1. **Middleware personnalisé**
   ```php
   'middleware' => ['web', CustomMiddleware::class]
   ```

2. **Vues personnalisées**
   ```bash
   php artisan vendor:publish --tag=db-studio-views
   ```

3. **Service réutilisable**
   ```php
   use DbStudio\Services\DatabaseService;
   
   class YourController {
       public function __construct(private DatabaseService $db) {}
   }
   ```

4. **API publique**
   - Tous les endpoints sont accessibles programmatiquement
   - Format JSON standard

---

## 🎯 Principes de design

### SOLID

- **S**ingle Responsibility : Chaque classe a une responsabilité unique
- **O**pen/Closed : Extensible via configuration et middleware
- **L**iskov Substitution : Service injectable partout
- **I**nterface Segregation : Interfaces claires et minimales
- **D**ependency Inversion : Injection de dépendances

### Patterns utilisés

- **Service Layer** : Logique métier séparée
- **Repository Pattern** : Abstraction de l'accès aux données
- **Singleton** : Service unique dans le conteneur
- **Factory** : Service Provider crée les instances
- **MVC** : Séparation modèle-vue-contrôleur

---

## 🔮 Évolutions futures

### Roadmap technique

1. **v2.0 : Backend**
   - Support multi-connexions
   - Cache des métadonnées
   - Export/Import de données
   - API GraphQL optionnelle

2. **v2.0 : Frontend**
   - Build avec Vite (optionnel)
   - Mode sombre complet
   - Thèmes personnalisables
   - Visualisation des relations

3. **v2.0 : Sécurité**
   - Logs d'activité
   - Historique des modifications
   - Rollback de requêtes
   - Deux-factor auth

---

## 📚 Ressources

- **Laravel Query Builder** : https://laravel.com/docs/queries
- **Vue.js 3** : https://vuejs.org/
- **Tailwind CSS** : https://tailwindcss.com/
- **REST API Best Practices** : https://restfulapi.net/

---

**Créé avec ❤️ pour la communauté Laravel**

