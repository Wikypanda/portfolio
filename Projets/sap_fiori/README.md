# Galerie de Tuiles SAP Fiori SAPUI5

Cette page affiche les captures d'écran et les illustrations de votre travail sur les tuiles SAP Fiori SAPUI5 réalisé chez Sabena TECHNICS.

## Structure du dossier

```
sap_fiori/
├── gallery.php          (Page principale - affiche la galerie)
├── img/                 (Dossier pour vos captures d'écran)
└── README.md           (Ce fichier)
```

## Comment ajouter vos captures d'écran

### Étape 1 : Placer les images

1. Placez vos captures d'écran (PNG, JPG) dans le dossier `img/`
   - Exemple : `img/list-report.png`, `img/analytics-view.jpg`, etc.

### Étape 2 : Configurer la galerie

Ouvrez `gallery.php` et recherchez la section `$screenshots`. Décommentez et modifiez les exemples :

```php
$screenshots = [
    [
        'id' => 1,
        'title' => 'Liste des articles',
        'description' => 'Vue Liste (List Report) affichant l\'ensemble des articles disponibles',
        'image' => 'img/screenshot1.png',
        'type' => 'List Report'
    ],
    [
        'id' => 2,
        'title' => 'Vue analytique',
        'description' => 'Analyse des ventes par période',
        'image' => 'img/analytics.png',
        'type' => 'Analytical Report'
    ],
    // Ajoutez d'autres captures...
];
```

### Champs disponibles

- **id** : Identifiant unique (numérique)
- **title** : Titre de la capture (affiché en gras)
- **description** : Description détaillée
- **image** : Chemin vers le fichier image (relatif au dossier `sap_fiori`)
- **type** : Type de tuile SAP (ex: "List Report", "Analytical Report", "Overview Page", "CDS View")

## Types de tuiles SAP Fiori courants

- **List Report** : Vue liste avec filtrage et tri
- **Analytical Report** : Vue avec graphiques et analyses
- **Overview Page** : Page d'accueil avec tuiles
- **CDS View** : Vue de donnée personnalisée
- **Object Page** : Détail d'un objet métier

## Conseils pour les captures d'écran

- **Résolution** : Idéalement 1200x800px ou plus
- **Format** : PNG (qualité élevée) ou JPG (taille réduite)
- **Contenu** : Masquez les données sensibles si nécessaire
- **Annotations** : Vous pouvez ajouter des annotations pour expliquer les zones clés

## Exemple complet

```php
$screenshots = [
    [
        'id' => 1,
        'title' => 'Tableau de bord - Vue Overview',
        'description' => 'Page d\'accueil avec tuiles SAP Fiori montrant les KPIs principaux',
        'image' => 'img/overview-page.png',
        'type' => 'Overview Page'
    ],
    [
        'id' => 2,
        'title' => 'Liste des commandes - List Report',
        'description' => 'Vue liste des commandes avec filtres, recherche et colonnes personnalisées',
        'image' => 'img/list-report.png',
        'type' => 'List Report'
    ],
    [
        'id' => 3,
        'title' => 'Analyse des ventes - Analytical Report',
        'description' => 'Rapport analytique avec graphiques et tableaux croisés',
        'image' => 'img/analytics.png',
        'type' => 'Analytical Report'
    ],
    [
        'id' => 4,
        'title' => 'Détail commande - Object Page',
        'description' => 'Page détail avec onglets et actions possibles',
        'image' => 'img/object-page.png',
        'type' => 'Object Page'
    ]
];
```

## Accès à la galerie

La galerie est accessible via :
- Le portfolio : cliquez sur le projet "Tuiles SAP Fiori SAPUI5"
- URL directe : `http://localhost/portfolio/projets/sap_fiori/gallery.php`

## Lien du projet dans le portfolio

Le projet est configuré dans `models/PortfolioModel.php` avec l'ID 4 :

```php
[
    'id' => 4,
    'title' => 'Tuiles SAP Fiori SAPUI5',
    'description' => 'Développement de tuiles et interfaces SAP S4/HANA...',
    'tech' => ['SAP S/4HANA', 'SAPUI5', 'CDS Views', 'Fiori', 'OData'],
    'link' => 'projets/sap_fiori/gallery.php',
    ...
]
```

Bonne chance ! 🚀
