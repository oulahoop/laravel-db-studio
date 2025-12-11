# 🚀 Quick Start - Laravel DB Studio

Démarrez avec Laravel DB Studio en 5 minutes !

---

## ⚡ Installation express (30 secondes)

```bash
# Dans votre projet Laravel existant
composer require oulagang/laravel-db-studio
```

C'est tout ! Le package est auto-découvert par Laravel.

---

## 🎯 Premier lancement (30 secondes)

```bash
# Démarrez votre serveur Laravel
php artisan serve
```

Ouvrez votre navigateur : **http://localhost:8000/db-studio**

Vous devriez voir l'interface avec la liste de vos tables !

---

## ✨ Premiers pas (4 minutes)

### 1. Explorer vos tables (1 min)

- **Sidebar gauche** : Cliquez sur n'importe quelle table
- **Vue principale** : Voyez toutes vos données
- **Colonnes** : Cliquez sur les en-têtes pour trier

### 2. Rechercher des données (30 sec)

- Tapez dans la barre de recherche en haut
- La recherche s'applique à toutes les colonnes
- Les résultats se filtrent automatiquement

### 3. Modifier une ligne (1 min)

- Cliquez sur l'icône **✏️** d'une ligne
- Modifiez les champs dans le formulaire
- Cliquez sur **Enregistrer**

### 4. Créer une ligne (1 min)

- Cliquez sur **⊕ Nouvelle ligne** en haut à droite
- Remplissez les champs
- Cliquez sur **Enregistrer**

### 5. Exécuter une requête SQL (30 sec)

- Cliquez sur **SQL Query** dans le header
- Tapez votre requête SELECT
- Cliquez sur **Exécuter**

---

## 🎨 Interface en un coup d'œil

```
┌─────────────────────────────────────────────────────────────┐
│  🗄️ Laravel DB Studio         🔍 SQL Query   🔄 Refresh    │  ← Header
└─────────────────────────────────────────────────────────────┘
┌──────────┬──────────────────────────────────────────────────┐
│          │  📊 users                    ⊕ Nouvelle ligne   │
│ Tables   │  ───────────────────────────────────────────────│  ← Table actuelle
│ ────     │  🔍 Rechercher...                               │
│          │                                                  │
│ users    │  ┌──────┬────┬──────────┬─────────────────────┐│
│ posts    │  │ ✏️🗑️ │ id │ name     │ email              ││  ← Données
│ comments │  │ ✏️🗑️ │ 1  │ John     │ john@example.com   ││
│          │  │ ✏️🗑️ │ 2  │ Jane     │ jane@example.com   ││
│          │  └──────┴────┴──────────┴─────────────────────┘│
│          │                                                  │
│          │  ◀ Page 1 / 3 ▶                                │  ← Pagination
└──────────┴──────────────────────────────────────────────────┘
```

---

## 🔧 Configuration basique (optionnel)

### Publier la configuration

```bash
php artisan vendor:publish --tag=db-studio-config
```

Cela crée `config/db-studio.php` que vous pouvez modifier.

### Options principales

```php
// config/db-studio.php

return [
    // Activer/désactiver (utile en production)
    'enabled' => true,
    
    // Exclure des tables sensibles
    'excluded_tables' => [
        'migrations',
        'password_resets',
    ],
    
    // Désactiver l'édition (mode lecture seule)
    'allow_edit' => true,
    'allow_delete' => true,
];
```

### Variables d'environnement

```env
# .env

# Désactiver en production
DB_STUDIO_ENABLED=false

# Permissions
DB_STUDIO_ALLOW_EDIT=true
DB_STUDIO_ALLOW_DELETE=true
```

---

## 🔒 Sécuriser rapidement

### Option 1 : Désactiver en production

```env
# .env.production
DB_STUDIO_ENABLED=false
```

### Option 2 : Protéger par mot de passe

```php
// config/db-studio.php
'middleware' => ['web', 'auth'],
```

Maintenant seuls les utilisateurs connectés peuvent accéder.

### Option 3 : Admin uniquement

```php
// config/db-studio.php
'middleware' => ['web', 'auth', 'admin'],
```

(Nécessite un middleware `admin` dans votre app)

---

## 🎯 Cas d'usage rapides

### Trouver un utilisateur par email

1. Cliquez sur la table **users**
2. Tapez l'email dans la recherche
3. Voilà ! L'utilisateur apparaît

### Changer le rôle d'un utilisateur

1. Trouvez l'utilisateur
2. Cliquez sur **✏️**
3. Changez le champ `role`
4. Sauvegardez

### Compter les articles publiés

1. Cliquez sur **SQL Query**
2. Tapez : `SELECT COUNT(*) as total FROM posts WHERE status = 'published'`
3. Exécutez

### Voir la structure d'une table

1. Sélectionnez une table
2. Les colonnes sont listées avec leurs types
3. Les icônes indiquent :
   - 🔑 = Clé primaire
   - ⚠️ = Champ obligatoire

---

## 💡 Raccourcis et astuces

### Recherche
- La recherche s'applique à **toutes les colonnes**
- Elle est **debounced** (attend 500ms avant de chercher)
- Elle est **insensible à la casse**

### Tri
- Cliquez sur un **en-tête de colonne** pour trier
- Cliquez à nouveau pour **inverser l'ordre**

### Pagination
- **◀ ▶** pour naviguer
- **50 lignes par page** par défaut
- Modifiable dans la config

### Formulaire d'édition
- Les champs **obligatoires** ont une **⭐**
- Les **clés primaires** sont grisées
- Les **types de champs** s'adaptent automatiquement

---

## 🐛 Problèmes courants

### "Page not found" (404)

**Solution** : Nettoyez le cache
```bash
php artisan route:clear
php artisan config:clear
```

### Aucune table ne s'affiche

**Solution 1** : Vérifiez votre connexion DB dans `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=votre_base
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

**Solution 2** : Testez la connexion
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

### Erreur CSRF (419)

**Solution** : Rechargez la page (F5)

---

## 📚 En savoir plus

### Documentation complète

- **[README.md](README.md)** - Vue d'ensemble
- **[USAGE.md](USAGE.md)** - Guide détaillé
- **[ARCHITECTURE.md](ARCHITECTURE.md)** - Comment ça marche
- **[TROUBLESHOOTING.md](TROUBLESHOOTING.md)** - Résoudre les problèmes

### API REST

Si vous voulez utiliser l'API programmatiquement :

```javascript
// Lister les tables
fetch('/db-studio/api/tables')
  .then(r => r.json())
  .then(data => console.log(data));

// Récupérer les données d'une table
fetch('/db-studio/api/tables/users/data')
  .then(r => r.json())
  .then(data => console.log(data));
```

Voir [README.md](README.md#api-endpoints) pour tous les endpoints.

---

## 🎉 Vous êtes prêt !

Vous savez maintenant :
- ✅ Installer le package
- ✅ Naviguer dans l'interface
- ✅ Voir et modifier des données
- ✅ Exécuter des requêtes SQL
- ✅ Sécuriser l'accès
- ✅ Résoudre les problèmes courants

---

## 💬 Besoin d'aide ?

- 📖 [Documentation complète](README.md)
- 🐛 [Signaler un bug](https://github.com/oulagang/laravel-db-studio/issues)
- 💡 [Demander une feature](https://github.com/oulagang/laravel-db-studio/issues)
- 💬 [Discussions](https://github.com/oulagang/laravel-db-studio/discussions)

---

## 🚀 Prochaines étapes

### Explorer davantage
- Essayez toutes les tables de votre DB
- Testez les différents types de colonnes
- Expérimentez avec les requêtes SQL

### Personnaliser
- Ajustez la configuration
- Excluez les tables sensibles
- Configurez les permissions

### Sécuriser
- Ajoutez de l'authentification
- Désactivez en production
- Restreignez par IP si nécessaire

---

**Bon développement avec Laravel DB Studio ! 💻✨**

---

## 📊 Mémo des commandes

```bash
# Installation
composer require oulagang/laravel-db-studio

# Configuration (optionnel)
php artisan vendor:publish --tag=db-studio-config

# Démarrer le serveur
php artisan serve

# Nettoyer les caches
php artisan route:clear
php artisan config:clear
php artisan view:clear
php artisan cache:clear

# Tester la connexion DB
php artisan tinker
>>> DB::connection()->getPdo();
```

---

## 🔗 Liens utiles

- **Package** : [GitHub](https://github.com/oulagang/laravel-db-studio)
- **Docs Laravel** : [laravel.com/docs](https://laravel.com/docs)
- **Support** : [GitHub Issues](https://github.com/oulagang/laravel-db-studio/issues)

