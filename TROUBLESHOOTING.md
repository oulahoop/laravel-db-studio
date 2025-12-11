# Guide de dépannage - Laravel DB Studio 🔧

Ce guide vous aide à résoudre les problèmes courants que vous pourriez rencontrer.

## 🚨 Problèmes courants

### 1. Page blanche ou erreur 404

#### Symptôme
La page `/db-studio` affiche une erreur 404 ou une page blanche.

#### Causes possibles
- Le package n'est pas correctement installé
- Les routes ne sont pas chargées
- Cache de routes/config

#### Solutions

**Solution 1 : Vérifier l'installation**
```bash
composer show oulagang/laravel-db-studio
```

Si le package n'apparaît pas :
```bash
composer require oulagang/laravel-db-studio
```

**Solution 2 : Nettoyer les caches**
```bash
php artisan route:clear
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

**Solution 3 : Vérifier la configuration**
```php
// config/db-studio.php ou .env
'enabled' => true, // Doit être à true
```

**Solution 4 : Lister les routes**
```bash
php artisan route:list | grep db-studio
```

Vous devriez voir :
```
GET|HEAD  db-studio ................... db-studio.index
GET|HEAD  db-studio/api/tables ......... db-studio.api.tables
...
```

---

### 2. Aucune table ne s'affiche

#### Symptôme
L'interface s'affiche mais la sidebar est vide ou affiche "Loading...".

#### Causes possibles
- Erreur de connexion à la base de données
- Base de données vide
- Erreur JavaScript dans la console

#### Solutions

**Solution 1 : Vérifier la connexion DB**
```bash
php artisan tinker
```
```php
DB::connection()->getPdo();
// Devrait retourner l'objet PDO sans erreur
```

**Solution 2 : Vérifier .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=votre_base
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

**Solution 3 : Tester manuellement**
```bash
php artisan tinker
```
```php
\DbStudio\Services\DatabaseService::class
$service = app(\DbStudio\Services\DatabaseService::class);
$service->getTables();
// Devrait retourner un array de tables
```

**Solution 4 : Vérifier la console du navigateur**
- Ouvrir les DevTools (F12)
- Onglet Console
- Chercher les erreurs JavaScript
- Onglet Network pour voir les requêtes API

**Solution 5 : Tester l'API directement**
```bash
curl http://localhost:8000/db-studio/api/tables
```

Devrait retourner :
```json
{
  "success": true,
  "data": [...]
}
```

---

### 3. Erreur CSRF Token Mismatch

#### Symptôme
Erreur 419 lors de la création, modification ou suppression de données.

#### Causes possibles
- Session expirée
- Middleware CSRF mal configuré
- Cookie de session bloqué

#### Solutions

**Solution 1 : Recharger la page**
- Appuyer sur F5 pour recharger
- Réessayer l'opération

**Solution 2 : Vérifier SESSION_DRIVER**
```env
# .env
SESSION_DRIVER=file  # ou database, redis, etc.
```

**Solution 3 : Vérifier les cookies**
- Ouvrir DevTools > Application > Cookies
- Vérifier que `laravel_session` existe

**Solution 4 : Middleware dans config**
```php
// config/db-studio.php
'middleware' => ['web'], // 'web' middleware inclut CSRF
```

---

### 4. Erreur 500 lors du chargement des données

#### Symptôme
Erreur serveur 500 lors de la sélection d'une table.

#### Solutions

**Solution 1 : Activer le mode debug**
```env
# .env
APP_DEBUG=true
```

Rechargez et regardez le message d'erreur détaillé.

**Solution 2 : Vérifier les logs**
```bash
tail -f storage/logs/laravel.log
```

**Solution 3 : Problème de mémoire**
Si vous avez de très grandes tables :
```php
// config/db-studio.php
'per_page' => 20, // Réduire le nombre de lignes par page
```

**Solution 4 : Timeout de requête**
Pour de très grandes tables :
```php
// Dans DatabaseService.php
DB::statement('SET SESSION sql_mode = ""');
set_time_limit(300); // 5 minutes
```

---

### 5. Les modifications ne sont pas sauvegardées

#### Symptôme
Vous modifiez une ligne mais les changements ne sont pas persistés.

#### Solutions

**Solution 1 : Vérifier les permissions**
```php
// config/db-studio.php
'allow_edit' => true,
```

**Solution 2 : Vérifier la clé primaire**
La table doit avoir une clé primaire définie. Vérifier avec :
```sql
SHOW KEYS FROM votre_table WHERE Key_name = 'PRIMARY';
```

**Solution 3 : Vérifier les erreurs réseau**
- DevTools > Network
- Regarder la réponse de la requête PUT
- Vérifier le status code (devrait être 200)

---

### 6. Requête SQL personnalisée ne fonctionne pas

#### Symptôme
L'éditeur SQL retourne une erreur.

#### Causes possibles
- Requête non-SELECT
- Erreur de syntaxe SQL
- Permission insuffisante

#### Solutions

**Solution 1 : Vérifier le type de requête**
Seules les requêtes SELECT sont autorisées par sécurité.

```sql
✅ SELECT * FROM users WHERE id = 1
❌ UPDATE users SET name = 'John'
❌ DELETE FROM users
```

**Solution 2 : Autoriser d'autres types (DANGER)**
```php
// config/db-studio.php
'allow_custom_queries' => true,

// Dans DatabaseService.php (modifier le code)
// Retirer la vérification preg_match('/^SELECT/i', $sql)
// ⚠️ ATTENTION : Risque de sécurité !
```

**Solution 3 : Vérifier la syntaxe**
Testez votre requête dans un client SQL d'abord (phpMyAdmin, TablePlus, etc.)

---

### 7. Interface lente ou figée

#### Symptôme
L'interface met du temps à répondre ou se fige.

#### Solutions

**Solution 1 : Réduire la pagination**
```php
// config/db-studio.php
'per_page' => 25, // Au lieu de 50
```

**Solution 2 : Indexer vos tables**
```sql
CREATE INDEX idx_name ON users(name);
```

**Solution 3 : Exclure les grandes tables**
```php
// config/db-studio.php
'excluded_tables' => [
    'big_logs_table',
    'analytics_events',
],
```

**Solution 4 : Vérifier la mémoire PHP**
```ini
; php.ini
memory_limit = 256M
```

---

### 8. Erreur de permissions (403 Forbidden)

#### Symptôme
Accès refusé à `/db-studio`.

#### Solutions

**Solution 1 : Vérifier la configuration**
```php
// config/db-studio.php
'enabled' => true,
```

**Solution 2 : Retirer l'authentification (dev seulement)**
```php
// config/db-studio.php
'middleware' => ['web'], // Retirer 'auth' si présent
```

**Solution 3 : Ajouter la permission**
Si vous utilisez un système de permissions :
```php
// AuthServiceProvider.php
Gate::define('access-db-studio', function ($user) {
    return true; // Ou votre logique
});
```

---

### 9. Problème avec PostgreSQL

#### Symptôme
Erreurs spécifiques à PostgreSQL.

#### Solutions

**Solution 1 : Schema public**
PostgreSQL utilise des schemas. Vérifiez :
```sql
SELECT schemaname FROM pg_tables WHERE tablename = 'votre_table';
```

**Solution 2 : Configuration**
```php
// config/database.php
'pgsql' => [
    'driver' => 'pgsql',
    'schema' => 'public',
    // ...
],
```

---

### 10. Problème avec SQLite

#### Symptôme
Erreurs avec SQLite.

#### Solutions

**Solution 1 : Vérifier le fichier existe**
```bash
ls -la database/database.sqlite
```

**Solution 2 : Permissions**
```bash
chmod 664 database/database.sqlite
chmod 775 database
```

**Solution 3 : Configuration**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/chemin/absolu/vers/database.sqlite
```

---

## 🔍 Outils de diagnostic

### Script de diagnostic complet

Créez `diagnose.php` à la racine de votre projet Laravel :

```php
<?php

use DbStudio\Services\DatabaseService;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Laravel DB Studio Diagnostic ===\n\n";

// 1. Version PHP
echo "PHP Version: " . PHP_VERSION . "\n";

// 2. Laravel Version
echo "Laravel Version: " . app()->version() . "\n";

// 3. Package installé
try {
    $service = app(DatabaseService::class);
    echo "✅ DatabaseService: OK\n";
} catch (\Exception $e) {
    echo "❌ DatabaseService: " . $e->getMessage() . "\n";
}

// 4. Connexion DB
try {
    DB::connection()->getPdo();
    echo "✅ Database Connection: OK\n";
    echo "   Driver: " . config('database.default') . "\n";
} catch (\Exception $e) {
    echo "❌ Database Connection: " . $e->getMessage() . "\n";
}

// 5. Tables
try {
    $tables = $service->getTables();
    echo "✅ Tables: " . count($tables) . " found\n";
} catch (\Exception $e) {
    echo "❌ Tables: " . $e->getMessage() . "\n";
}

// 6. Configuration
echo "\n=== Configuration ===\n";
echo "Enabled: " . (config('db-studio.enabled') ? 'Yes' : 'No') . "\n";
echo "Middleware: " . implode(', ', config('db-studio.middleware')) . "\n";
echo "Allow Edit: " . (config('db-studio.allow_edit') ? 'Yes' : 'No') . "\n";
echo "Allow Delete: " . (config('db-studio.allow_delete') ? 'Yes' : 'No') . "\n";

// 7. Routes
echo "\n=== Routes ===\n";
$routes = collect(app('router')->getRoutes())->filter(function ($route) {
    return str_contains($route->uri(), 'db-studio');
});
echo "DB Studio routes: " . $routes->count() . "\n";

echo "\n=== Diagnostic Complete ===\n";
```

Exécutez :
```bash
php diagnose.php
```

---

## 📞 Support

Si aucune de ces solutions ne fonctionne :

1. **Ouvrez une issue GitHub** avec :
   - La sortie du script de diagnostic
   - Votre version de Laravel/PHP
   - Le message d'erreur complet
   - Les étapes pour reproduire

2. **Fournissez le contexte** :
   - OS (macOS, Linux, Windows)
   - Environnement (local, Docker, Vagrant)
   - Base de données (MySQL, PostgreSQL, SQLite)

3. **Logs utiles** :
   ```bash
   tail -50 storage/logs/laravel.log
   ```

---

## ✅ Checklist de vérification

Avant de demander de l'aide, vérifiez :

- [ ] Package correctement installé (`composer show oulagang/laravel-db-studio`)
- [ ] Configuration publiée si nécessaire
- [ ] Cache nettoyé (`php artisan config:clear`, etc.)
- [ ] `.env` correctement configuré
- [ ] Connexion DB fonctionnelle
- [ ] Logs consultés (`storage/logs/laravel.log`)
- [ ] Console navigateur vérifiée (F12)
- [ ] Mode debug activé (`APP_DEBUG=true`)
- [ ] Routes listées (`php artisan route:list | grep db-studio`)

---

**Besoin d'aide ? Ouvrez une issue sur [GitHub](https://github.com/oulagang/laravel-db-studio/issues) !**

