# Changelog

Toutes les modifications notables de Laravel DB Studio seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet adhère au [Semantic Versioning](https://semver.org/lang/fr/).

## [1.0.0] - 2025-12-10

### 🎉 Première version

#### Ajouté
- ✨ Interface web moderne avec Vue.js 3 et Tailwind CSS
- 📊 Visualisation de toutes les tables de la base de données
- 🔍 Recherche globale dans les tables
- ↕️ Tri des colonnes
- 📄 Pagination automatique (50 lignes par page par défaut)
- ✏️ CRUD complet (Create, Read, Update, Delete)
- 🏗️ Affichage de la structure des tables (colonnes, types, indexes, clés étrangères)
- 💻 Éditeur SQL pour requêtes SELECT personnalisées
- 🔐 Protection CSRF automatique
- 🛡️ Middleware de sécurité personnalisable
- ⚙️ Configuration complète via fichier config
- 🚫 Exclusion de tables sensibles
- 🌐 Support MySQL, PostgreSQL et SQLite
- 📱 Interface responsive
- 🎨 Design moderne et intuitif
- 🔒 Mode lecture seule configurable
- 📦 Installation via Composer avec auto-discovery

#### API REST
- `GET /db-studio` - Interface web
- `GET /db-studio/api/tables` - Liste des tables
- `GET /db-studio/api/tables/{table}/structure` - Structure d'une table
- `GET /db-studio/api/tables/{table}/data` - Données paginées
- `GET /db-studio/api/tables/{table}/rows/{id}` - Une ligne spécifique
- `POST /db-studio/api/tables/{table}/rows` - Créer une ligne
- `PUT /db-studio/api/tables/{table}/rows/{id}` - Modifier une ligne
- `DELETE /db-studio/api/tables/{table}/rows/{id}` - Supprimer une ligne
- `POST /db-studio/api/query` - Exécuter une requête SQL

#### Services
- `DatabaseService` - Service complet pour interactions avec la DB
  - `getTables()` - Récupération des tables avec métadonnées
  - `getTableStructure()` - Structure détaillée
  - `getTableData()` - Données avec pagination, recherche et tri
  - `insertRow()`, `updateRow()`, `deleteRow()` - CRUD
  - `executeQuery()` - Requêtes SQL sécurisées

#### Configuration
- Activation/désactivation globale
- Middlewares personnalisables
- Tables à exclure
- Permissions granulaires (edit, delete, queries)
- Pagination configurable
- Support des thèmes (prévu pour v1.1)

#### Documentation
- README.md complet avec exemples
- USAGE.md avec cas d'usage avancés
- ARCHITECTURE.md expliquant la structure du projet
- Commentaires dans le code

### Sécurité
- Protection contre les injections SQL via Query Builder
- Validation des requêtes SQL (SELECT uniquement)
- Token CSRF obligatoire
- Middleware d'autorisation
- Configuration pour production

---

## [À venir] - Versions futures

### [1.1.0] - Prévu Q1 2026

#### Prévu
- 🌙 Mode sombre complet
- 📊 Export de données (CSV, SQL, JSON)
- 📥 Import de données
- 📜 Historique des requêtes exécutées
- 🔗 Visualisation des relations entre tables
- 🎨 Thèmes personnalisables
- 🌍 Internationalisation (i18n)
- 📱 Amélioration mobile

### [1.2.0] - Prévu Q2 2026

#### Prévu
- 🗄️ Support multi-connexions (plusieurs bases de données)
- 💾 Cache des métadonnées pour améliorer les performances
- 🔎 Générateur de requêtes visuel
- 📈 Statistiques sur les tables
- 🔐 Logs d'activité
- ⏮️ Historique des modifications avec rollback

### [2.0.0] - Prévu Q3 2026

#### Prévu
- 🚀 Refonte complète du frontend avec build Vite (optionnel)
- 📊 Visualisation de données (graphiques)
- 🤖 Suggestions SQL intelligentes
- 🔐 Authentification deux facteurs
- 🌐 API GraphQL
- 🎯 Support des views et stored procedures
- 🔍 Recherche full-text avancée

---

## Notes de version

### Comment mettre à jour

```bash
composer update oulagang/laravel-db-studio
```

### Compatibilité

- **Laravel** : 10.x, 11.x, 12.x
- **PHP** : 8.1+
- **Bases de données** : MySQL 5.7+, PostgreSQL 10+, SQLite 3+

### Breaking Changes

Aucun pour l'instant (première version).

---

## Contribution

Vous avez trouvé un bug ou vous avez une idée de fonctionnalité ?
Ouvrez une issue sur [GitHub](https://github.com/oulagang/laravel-db-studio/issues) !

---

[1.0.0]: https://github.com/oulagang/laravel-db-studio/releases/tag/v1.0.0

