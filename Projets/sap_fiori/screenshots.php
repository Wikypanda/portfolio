<?php
/**
 * Fichier de configuration des captures d'écran - SAP Fiori Gallery
 * 
 * Utilisez ce fichier pour centraliser vos screenshots
 * et les inclure dans gallery.php
 * 
 * Pour utiliser ce fichier dans gallery.php :
 * 1. Dans gallery.php, remplacez la section $screenshots par :
 *    require_once 'screenshots.php';
 * 2. Assurez-vous que $screenshots est défini ci-dessous
 */

$screenshots = [
    // ==========================================
    // EXEMPLE 1 : Vue Overview
    // ==========================================
    // [
    //     'id' => 1,
    //     'title' => 'Page Overview - Tableau de bord SAP Fiori',
    //     'description' => 'Vue d\'accueil avec tuiles SAP Fiori montrant les indicateurs clés et navigationrapide vers les modules',
    //     'image' => 'img/01-overview-page.png',
    //     'type' => 'Overview Page'
    // ],

    // ==========================================
    // EXEMPLE 2 : List Report
    // ==========================================
    // [
    //     'id' => 2,
    //     'title' => 'List Report - Gestion des articles',
    //     'description' => 'Vue liste des articles avec filtres dynamiques, colonnes personnalisées et actions en masse',
    //     'image' => 'img/02-list-report.png',
    //     'type' => 'List Report'
    // ],

    // ==========================================
    // EXEMPLE 3 : Analytical Report
    // ==========================================
    // [
    //     'id' => 3,
    //     'title' => 'Analytical Report - Analyse des ventes',
    //     'description' => 'Rapport analytique avec graphiques, tableaux croisés dynamiques et drill-down possibilities',
    //     'image' => 'img/03-analytics.png',
    //     'type' => 'Analytical Report'
    // ],

    // ==========================================
    // EXEMPLE 4 : Object Page
    // ==========================================
    // [
    //     'id' => 4,
    //     'title' => 'Object Page - Détail d\'une commande',
    //     'description' => 'Page détail avec onglets multiples, actions, et information enrichie',
    //     'image' => 'img/04-object-page.png',
    //     'type' => 'Object Page'
    // ],

    // ==========================================
    // EXEMPLE 5 : CDS View
    // ==========================================
    // [
    //     'id' => 5,
    //     'title' => 'CDS View - Composition de données',
    //     'description' => 'Vue CDS personnalisée pour agréger des données de plusieurs tables SAP',
    //     'image' => 'img/05-cds-view.png',
    //     'type' => 'CDS View'
    // ],

];

/*
 * INSTRUCTIONS DE REMPLISSAGE :
 * 
 * 1. Décommentez les exemples ci-dessus
 * 2. Modifiez les valeurs (title, description, image, type)
 * 3. Placez vos images dans le dossier img/
 * 4. Modifiez gallery.php pour inclure ce fichier :
 *    - Cherchez : $screenshots = [ ... ];
 *    - Remplacez par : require_once 'screenshots.php';
 * 
 * FORMATS D'IMAGE :
 * - PNG : Meilleure qualité, fichiers plus volumineux
 * - JPG : Bonne qualité, fichiers plus petits
 * - Recommandé : 1200x800px minimum
 * 
 * TYPES DE TUILES SAP FIORI :
 * - Overview Page     : Page d'accueil avec tuiles
 * - List Report       : Vue liste filtrable
 * - Analytical Report : Rapports avec graphiques
 * - Object Page       : Détail d'un objet
 * - Worklist          : Liste de tâches
 * - CDS View          : Vue de données personnalisée
 */
?>
