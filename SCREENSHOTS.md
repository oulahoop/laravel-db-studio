# Screenshots et Démos - Laravel DB Studio

> Note: Ajoutez vos vraies captures d'écran une fois le projet déployé

## Interface principale

```
┌─────────────────────────────────────────────────────────────────────────┐
│  🗄️ Laravel DB Studio                      🔍 SQL Query   🔄 Refresh  │
└─────────────────────────────────────────────────────────────────────────┘
┌──────────────┬──────────────────────────────────────────────────────────┐
│              │                                                          │
│ 🔍 Search    │  📊 users                           ⊕ Nouvelle ligne   │
│ ───────────  │  ─────────────────────────────────────────────────────  │
│              │  🔍 Rechercher dans la table...              🔎         │
│ 📊 users     │  ─────────────────────────────────────────────────────  │
│   15 rows    │                                                          │
│   5 cols     │  ┌───────┬────────┬──────────┬───────────┬────────────┐ │
│              │  │Actions│ id 🔑  │ name     │ email     │ created_at │ │
│ 📊 posts     │  ├───────┼────────┼──────────┼───────────┼────────────┤ │
│   42 rows    │  │ ✏️ 🗑️ │ 1      │ John Doe │john@ex.com│ 2024-01-01 │ │
│   8 cols     │  │ ✏️ 🗑️ │ 2      │ Jane Smith│jane@ex.com│ 2024-01-02 │ │
│              │  │ ✏️ 🗑️ │ 3      │ Bob Wilson│bob@ex.com │ 2024-01-03 │ │
│ 📊 comments  │  └───────┴────────┴──────────┴───────────┴────────────┘ │
│   128 rows   │                                                          │
│   6 cols     │  Affichage de 1 à 50 sur 150 résultats                  │
│              │  ◀ Page 1 / 3 ▶                                         │
└──────────────┴──────────────────────────────────────────────────────────┘
```

## Modal d'édition

```
┌─────────────────────────────────────────────────────────┐
│  Modifier une ligne                              ✕     │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  id * (integer)                                         │
│  ┌─────────────────────────────────────────────────┐   │
│  │ 1                                               │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
│  name * (varchar)                                       │
│  ┌─────────────────────────────────────────────────┐   │
│  │ John Doe                                        │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
│  email * (varchar)                                      │
│  ┌─────────────────────────────────────────────────┐   │
│  │ john@example.com                                │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
│  created_at (timestamp)                                 │
│  ┌─────────────────────────────────────────────────┐   │
│  │ 2024-01-01 10:30:00                             │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                              [ Annuler ] [ 💾 Enregistrer ]│
└─────────────────────────────────────────────────────────┘
```

## Éditeur SQL

```
┌─────────────────────────────────────────────────────────┐
│  Éditeur SQL                                     ✕     │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ┌─────────────────────────────────────────────────┐   │
│  │ SELECT * FROM users                             │   │
│  │ WHERE created_at > '2024-01-01'                 │   │
│  │ ORDER BY name ASC                               │   │
│  │                                                 │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
│  [ ▶ Exécuter ]                                        │
│                                                         │
│  Résultats:                                             │
│  ┌─────────────────────────────────────────────────┐   │
│  │ [                                               │   │
│  │   {                                             │   │
│  │     "id": 1,                                    │   │
│  │     "name": "John Doe",                         │   │
│  │     "email": "john@example.com",                │   │
│  │     "created_at": "2024-01-01 10:30:00"         │   │
│  │   },                                            │   │
│  │   ...                                           │   │
│  │ ]                                               │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

## Vue de la structure

```
┌─────────────────────────────────────────────────────────────────────────┐
│  📊 Structure de la table: users                                       │
└─────────────────────────────────────────────────────────────────────────┘

Colonnes (5)
┌────────────┬──────────┬──────────┬─────────┬───────────────┐
│ Nom        │ Type     │ Nullable │ Default │ Auto Increment│
├────────────┼──────────┼──────────┼─────────┼───────────────┤
│ id         │ bigint   │ Non      │ NULL    │ Oui           │
│ name       │ varchar  │ Non      │ NULL    │ Non           │
│ email      │ varchar  │ Non      │ NULL    │ Non           │
│ password   │ varchar  │ Non      │ NULL    │ Non           │
│ created_at │ timestamp│ Oui      │ NULL    │ Non           │
└────────────┴──────────┴──────────┴─────────┴───────────────┘

Index (2)
┌─────────────┬──────────┬───────────┬────────┐
│ Nom         │ Type     │ Colonnes  │ Unique │
├─────────────┼──────────┼───────────┼────────┤
│ PRIMARY     │ PRIMARY  │ id        │ Oui    │
│ users_email │ INDEX    │ email     │ Oui    │
└─────────────┴──────────┴───────────┴────────┘

Clés étrangères (0)
Aucune clé étrangère définie
```

## Sidebar avec recherche

```
┌─────────────────┐
│ 🔍 Search       │
│ ───────────────│
│ ┌─────────────┐│
│ │ user        ││
│ └─────────────┘│
│                 │
│ ✅ users        │
│   150 rows      │
│   12 cols       │
│                 │
│ 📊 user_roles   │
│   45 rows       │
│   4 cols        │
│                 │
│ 📊 user_meta    │
│   320 rows      │
│   5 cols        │
│                 │
└─────────────────┘
```

## États de chargement

### Chargement des tables
```
┌─────────────────┐
│                 │
│                 │
│     🔄          │
│   Chargement... │
│                 │
│                 │
└─────────────────┘
```

### Aucune table sélectionnée
```
┌──────────────────────────────────┐
│                                  │
│          🗄️                      │
│                                  │
│  Sélectionnez une table          │
│  pour commencer                  │
│                                  │
└──────────────────────────────────┘
```

## Messages de confirmation

### Suppression
```
┌─────────────────────────────────────┐
│  ⚠️  Confirmation                   │
├─────────────────────────────────────┤
│                                     │
│  Êtes-vous sûr de vouloir          │
│  supprimer cette ligne ?            │
│                                     │
│  Cette action est irréversible.     │
│                                     │
├─────────────────────────────────────┤
│        [ Annuler ]  [ 🗑️ Supprimer ]│
└─────────────────────────────────────┘
```

## Messages de succès

```
┌────────────────────────────────┐
│  ✅ Succès                     │
│  La ligne a été créée          │
└────────────────────────────────┘

┌────────────────────────────────┐
│  ✅ Succès                     │
│  La ligne a été modifiée       │
└────────────────────────────────┘

┌────────────────────────────────┐
│  ✅ Succès                     │
│  La ligne a été supprimée      │
└────────────────────────────────┘
```

## Messages d'erreur

```
┌────────────────────────────────┐
│  ❌ Erreur                     │
│  Impossible de charger         │
│  les données                   │
└────────────────────────────────┘

┌────────────────────────────────┐
│  ⚠️  Attention                 │
│  Cette requête SQL n'est pas   │
│  autorisée. Seules les         │
│  requêtes SELECT sont permises │
└────────────────────────────────┘
```

## Responsive - Vue mobile

```
┌──────────────────────┐
│ 🗄️ Laravel DB Studio │
│ ☰                 🔄 │
├──────────────────────┤
│                      │
│ 📊 users             │
│ 150 rows · 12 cols   │
│ ────────────────────│
│                      │
│ 🔍 Rechercher...     │
│                      │
│ ┌──────────────────┐│
│ │ id: 1            ││
│ │ name: John Doe   ││
│ │ email: john@...  ││
│ │ ✏️ Voir plus     ││
│ └──────────────────┘│
│                      │
│ ┌──────────────────┐│
│ │ id: 2            ││
│ │ name: Jane Smith ││
│ │ email: jane@...  ││
│ │ ✏️ Voir plus     ││
│ └──────────────────┘│
│                      │
│ ◀ Page 1/3 ▶        │
│                      │
└──────────────────────┘
```

## Palette de couleurs

```
Couleurs principales:
─────────────────────

🔵 Bleu (Primary)     #3B82F6  - Boutons, liens, accents
🟢 Vert (Success)     #10B981  - Succès, validation
🔴 Rouge (Danger)     #EF4444  - Erreurs, suppression
🟡 Jaune (Warning)    #F59E0B  - Avertissements
⚫ Gris (Neutral)     #6B7280  - Texte secondaire

Backgrounds:
────────────
Clair:    #F9FAFB
Blanc:    #FFFFFF
Sombre:   #1F2937 (pour futur mode sombre)
```

## Iconographie

```
Tables:       📊 🗄️
Actions:      ✏️ 🗑️ ⊕ 🔍
État:         ✅ ❌ ⚠️ 🔄
Navigation:   ◀ ▶ ☰
Clés:         🔑
Tri:          ↕️ ⬆️ ⬇️
```

---

## Comment ajouter de vraies captures

### Étape 1: Générer les screenshots

1. Installez le package dans un projet Laravel
2. Remplissez votre base avec des données de démo
3. Naviguez vers `/db-studio`
4. Prenez des captures d'écran de :
   - Interface principale
   - Modal d'édition
   - Éditeur SQL
   - Vue de structure
   - Vue responsive (DevTools > Responsive mode)

### Étape 2: Optimiser les images

```bash
# Installez optipng pour optimiser les PNG
brew install optipng

# Optimisez vos images
optipng -o7 screenshot-*.png
```

### Étape 3: Ajouter au README

```markdown
## Screenshots

### Interface principale
![Interface principale](docs/images/main-interface.png)

### Modal d'édition
![Modal d'édition](docs/images/edit-modal.png)

### Éditeur SQL
![Éditeur SQL](docs/images/sql-editor.png)
```

### Étape 4: Créer un GIF animé

```bash
# Utilisez LICEcap (macOS/Windows) ou peek (Linux)
# Enregistrez une démo de 30 secondes montrant:
# 1. Sélection d'une table
# 2. Recherche de données
# 3. Édition d'une ligne
# 4. Exécution d'une requête SQL

# Le GIF sera parfait pour le README principal
```

---

## Assets recommandés

Créez un dossier `docs/images/` avec :

```
docs/
└── images/
    ├── main-interface.png      (Interface principale)
    ├── edit-modal.png          (Modal d'édition)
    ├── sql-editor.png          (Éditeur SQL)
    ├── table-structure.png     (Structure de table)
    ├── mobile-view.png         (Vue mobile)
    ├── demo.gif                (Démo animée)
    └── logo.png                (Logo du projet)
```

---

## Créer un logo simple

```
Logo minimaliste en ASCII:
──────────────────────────

    ╔═══╗
    ║ 🗄️ ║  DB Studio
    ╚═══╝

Ou version plus élaborée:

    ╔════════════╗
    ║  DB        ║
    ║    Studio  ║
    ║        💻  ║
    ╚════════════╝
```

Pour un vrai logo, utilisez :
- Figma (gratuit)
- Canva (gratuit)
- Adobe Illustrator (payant)

---

## Badges pour le README

Ajoutez ces badges en haut du README :

```markdown
![Laravel](https://img.shields.io/badge/Laravel-10%2B-red)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)
![Vue.js](https://img.shields.io/badge/Vue.js-3-green)
![License](https://img.shields.io/badge/license-MIT-green)
![Downloads](https://img.shields.io/packagist/dt/oulagang/laravel-db-studio)
![Version](https://img.shields.io/packagist/v/oulagang/laravel-db-studio)
```

---

**N'oubliez pas de créer de vraies captures d'écran une fois le projet opérationnel !**

