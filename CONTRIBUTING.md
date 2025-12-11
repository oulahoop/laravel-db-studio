# Contributing to Laravel DB Studio 🤝

Merci de votre intérêt pour contribuer à Laravel DB Studio ! Ce document vous guide à travers le processus de contribution.

## 📋 Table des matières

- [Code of Conduct](#code-of-conduct)
- [Comment contribuer](#comment-contribuer)
- [Rapport de bugs](#rapport-de-bugs)
- [Suggestions de fonctionnalités](#suggestions-de-fonctionnalités)
- [Pull Requests](#pull-requests)
- [Standards de code](#standards-de-code)
- [Configuration de développement](#configuration-de-développement)

---

## Code of Conduct

En participant à ce projet, vous vous engagez à respecter notre Code of Conduct :

- Soyez respectueux envers tous les contributeurs
- Acceptez les critiques constructives
- Concentrez-vous sur ce qui est le mieux pour la communauté
- Faites preuve d'empathie envers les autres membres

---

## Comment contribuer

Il y a plusieurs façons de contribuer :

### 🐛 Signaler des bugs
Aidez-nous à améliorer le projet en signalant les problèmes que vous rencontrez.

### ✨ Suggérer des fonctionnalités
Partagez vos idées pour rendre Laravel DB Studio encore meilleur.

### 📝 Améliorer la documentation
Corrigez les fautes, clarifiez les explications, ajoutez des exemples.

### 💻 Contribuer au code
Corrigez des bugs, implémentez de nouvelles fonctionnalités.

### 🌍 Traduire
Aidez à rendre le projet accessible dans d'autres langues.

---

## Rapport de bugs

### Avant de signaler un bug

1. **Vérifiez la documentation** - La réponse est peut-être déjà là
2. **Cherchez dans les issues existantes** - Le problème a peut-être déjà été signalé
3. **Testez avec la dernière version** - Le bug a peut-être déjà été corrigé

### Comment signaler un bug

Créez une issue sur GitHub avec :

**Titre clair et descriptif**
```
[Bug] Le tri des colonnes ne fonctionne pas sur PostgreSQL
```

**Description détaillée**
```markdown
## Description
Le tri ne fonctionne pas quand je clique sur l'en-tête d'une colonne.

## Étapes pour reproduire
1. Aller sur /db-studio
2. Sélectionner une table
3. Cliquer sur l'en-tête "name"
4. Rien ne se passe

## Comportement attendu
La table devrait se trier par ordre alphabétique.

## Comportement actuel
Rien ne se passe, pas d'erreur dans la console.

## Environnement
- Laravel DB Studio: 1.0.0
- Laravel: 10.45
- PHP: 8.2
- Database: PostgreSQL 14
- OS: macOS Sonoma

## Logs / Captures d'écran
[Joindre captures d'écran ou logs si pertinent]
```

---

## Suggestions de fonctionnalités

### Avant de suggérer une fonctionnalité

1. **Vérifiez la roadmap** - Consultez [CHANGELOG.md](CHANGELOG.md)
2. **Cherchez dans les issues** - La fonctionnalité a peut-être déjà été suggérée
3. **Réfléchissez à l'utilité** - Est-ce utile pour la majorité des utilisateurs ?

### Comment suggérer une fonctionnalité

Créez une issue avec le label `enhancement` :

```markdown
## Description de la fonctionnalité
Ajouter un mode sombre pour l'interface.

## Motivation
Les développeurs travaillent souvent la nuit et préfèrent les interfaces sombres.

## Proposition de solution
- Ajouter un toggle dans le header
- Stocker la préférence dans localStorage
- Utiliser Tailwind dark mode

## Alternatives considérées
- Détection automatique via prefers-color-scheme
- Configuration dans le fichier config

## Informations supplémentaires
[Mockups, exemples d'autres projets, etc.]
```

---

## Pull Requests

### Processus

1. **Fork le repository**
   ```bash
   git clone https://github.com/votre-username/laravel-db-studio.git
   cd laravel-db-studio
   ```

2. **Créer une branche**
   ```bash
   git checkout -b feature/ma-super-fonctionnalite
   # ou
   git checkout -b fix/correction-bug-xyz
   ```

3. **Faire vos modifications**
   - Suivez les [standards de code](#standards-de-code)
   - Ajoutez des tests si applicable
   - Mettez à jour la documentation

4. **Commiter vos changements**
   ```bash
   git add .
   git commit -m "feat: ajout du mode sombre"
   ```

5. **Pousser vers GitHub**
   ```bash
   git push origin feature/ma-super-fonctionnalite
   ```

6. **Ouvrir une Pull Request**
   - Titre clair et descriptif
   - Description détaillée des changements
   - Référence les issues liées

### Template de Pull Request

```markdown
## Description
Ajout d'un mode sombre pour l'interface utilisateur.

## Type de changement
- [ ] Bug fix (changement qui corrige un problème)
- [x] New feature (changement qui ajoute une fonctionnalité)
- [ ] Breaking change (correction ou fonctionnalité qui cause un changement de comportement)
- [ ] Documentation update

## Checklist
- [x] Mon code suit les standards du projet
- [x] J'ai commenté mon code où nécessaire
- [x] J'ai mis à jour la documentation
- [x] Mes changements ne génèrent pas de nouveaux warnings
- [x] J'ai testé manuellement mes changements
- [ ] J'ai ajouté des tests (si applicable)

## Captures d'écran
[Joindre des captures si pertinent]

## Issues liées
Closes #42
```

---

## Standards de code

### PHP

Suivez [PSR-12](https://www.php-fig.org/psr/psr-12/) :

```php
<?php

namespace DbStudio\Services;

use Illuminate\Support\Facades\DB;

class ExampleService
{
    /**
     * Description de la méthode
     */
    public function exampleMethod(string $parameter): array
    {
        $result = DB::table('example')
            ->where('column', $parameter)
            ->get();
            
        return $result->toArray();
    }
}
```

### JavaScript / Vue.js

```javascript
// Utilisez camelCase pour les variables et fonctions
const tableData = [];

// Utilisez des noms descriptifs
function loadTableData() {
    // ...
}

// Commentez les parties complexes
// Cette fonction charge les données de la table
// et applique la pagination côté client
async function fetchAndPaginate() {
    // ...
}
```

### Conventions de nommage

- **Classes** : PascalCase (`DatabaseService`, `DBStudioController`)
- **Méthodes** : camelCase (`getTables`, `loadTableData`)
- **Variables** : camelCase (`$tableData`, `selectedTable`)
- **Constantes** : UPPER_SNAKE_CASE (`MAX_ROWS_PER_PAGE`)
- **Fichiers** : PascalCase pour les classes, kebab-case pour les autres

### Commits

Suivez [Conventional Commits](https://www.conventionalcommits.org/) :

```bash
# Fonctionnalité
git commit -m "feat: ajout du mode sombre"

# Correction
git commit -m "fix: correction du tri sur PostgreSQL"

# Documentation
git commit -m "docs: ajout d'exemples dans le README"

# Performance
git commit -m "perf: optimisation des requêtes de pagination"

# Refactoring
git commit -m "refactor: simplification du DatabaseService"

# Style
git commit -m "style: formatage du code selon PSR-12"

# Tests
git commit -m "test: ajout de tests pour getTables()"

# Build
git commit -m "chore: mise à jour des dépendances"
```

---

## Configuration de développement

### Prérequis

- PHP 8.1+
- Composer
- Laravel 10+
- MySQL, PostgreSQL ou SQLite

### Installation

1. **Cloner le repository**
   ```bash
   git clone https://github.com/oulagang/laravel-db-studio.git
   cd laravel-db-studio
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Créer un projet Laravel de test**
   ```bash
   cd ..
   composer create-project laravel/laravel test-app
   cd test-app
   ```

4. **Lier votre package local**
   ```json
   // test-app/composer.json
   {
       "repositories": [
           {
               "type": "path",
               "url": "../laravel-db-studio"
           }
       ],
       "require": {
           "oulagang/laravel-db-studio": "@dev"
       }
   }
   ```

5. **Installer le package**
   ```bash
   composer require oulagang/laravel-db-studio:@dev
   ```

6. **Tester vos modifications**
   ```bash
   php artisan serve
   # Visitez http://localhost:8000/db-studio
   ```

### Structure de test

```bash
test-app/
├── database/
│   └── database.sqlite     # Base de test
├── .env
└── ...

laravel-db-studio/
├── src/
│   ├── Services/
│   ├── Http/
│   └── ...
└── ...
```

### Debugging

```php
// Ajoutez des logs pour le debugging
\Log::info('Table data:', ['table' => $tableName, 'data' => $data]);

// Utilisez dd() pour debug rapide
dd($this->databaseService->getTables());

// Activez le query log
DB::enableQueryLog();
// ... vos requêtes ...
dd(DB::getQueryLog());
```

---

## Tests

### Tests manuels

Testez au minimum :

- [ ] Liste des tables s'affiche
- [ ] Sélection d'une table fonctionne
- [ ] Recherche fonctionne
- [ ] Tri fonctionne
- [ ] Pagination fonctionne
- [ ] Création de ligne fonctionne
- [ ] Modification de ligne fonctionne
- [ ] Suppression de ligne fonctionne
- [ ] Éditeur SQL fonctionne

### Tests sur différentes BDD

Testez sur :
- [ ] MySQL
- [ ] PostgreSQL
- [ ] SQLite

---

## Questions ?

Si vous avez des questions :

- Ouvrez une [Discussion GitHub](https://github.com/oulagang/laravel-db-studio/discussions)
- Contactez-moi via [email]

---

## Remerciements

Merci à tous les contributeurs qui font de Laravel DB Studio un meilleur outil ! 🙏

---

**Happy coding! 💻**

