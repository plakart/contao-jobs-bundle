<?php

declare(strict_types=1);

/*
 * This file is part of Contao Jobs Bundle.
 *
 * (c) plakart GmbH & Co. KG (https://plakart.de)
 * author Jannik Nölke (https://jaynoe.de)
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

// Legends
$GLOBALS['TL_LANG']['tl_content']['plakartjobs_legend'] = 'Job-Einstellungen';

// Fields
$GLOBALS['TL_LANG']['tl_content']['jumpTo'] ??= ['Weiterleitungsseite', 'Bitte wählen Sie die Seite, zu der Besucher beim Anklicken eines Stellenangebots weitergeleitet werden.'];
$GLOBALS['TL_LANG']['tl_content']['jobsCategories'] = ['Nach Kategorien filtern', 'Nur Stellenangebote aus den ausgewählten Kategorien anzeigen.'];
$GLOBALS['TL_LANG']['tl_content']['jobsSortBy'] = ['Sortieren nach', 'Bitte wählen Sie die Sortierreihenfolge der Stellenangebote.'];

// References
$GLOBALS['TL_LANG']['tl_content']['sortByOptions'] = [
    'date_asc'  => 'Datum aufsteigend',
    'date_desc' => 'Datum absteigend',
    'name_asc'  => 'Titel aufsteigend (A–Z)',
    'name_desc' => 'Titel absteigend (Z–A)',
];

$GLOBALS['TL_LANG']['tl_content']['jobsFeatured'] = ['Hervorgehobene Jobs', 'Hier legen Sie fest, wie hervorgehobene Stellenangebote behandelt werden.'];
$GLOBALS['TL_LANG']['tl_content']['jobsFeaturedOptions'] = [
    'all_items' => 'Alle Jobs anzeigen',
    'featured' => 'Nur hervorgehobene Jobs anzeigen',
    'unfeatured' => 'Hervorgehobene Jobs überspringen',
];

// Category exclusion and location filter
$GLOBALS['TL_LANG']['tl_content']['plakartjobs_filter_legend'] = 'Standortfilter';
$GLOBALS['TL_LANG']['tl_content']['jobsCategoriesExclude'] = ['Kategorien ausschließen', 'Stellenangebote aus den ausgewählten Kategorien nicht anzeigen. Jobs ohne Kategorie werden immer angezeigt.'];
$GLOBALS['TL_LANG']['tl_content']['jobsLocationFilter'] = ['Standorte im Filter', 'Diese Standorte erscheinen als Filter über der Liste. Die Reihenfolge lässt sich per Drag & Drop ändern. Ohne Auswahl wird kein Filter angezeigt.'];
$GLOBALS['TL_LANG']['tl_content']['jobsLocationDefault'] = ['Standard-Standort', 'Dieser Standort ist aktiv, solange der Besucher nichts ausgewählt hat. Ohne Auswahl gilt der erste Standort im Filter (bzw. „Alle“, falls aktiviert).'];
$GLOBALS['TL_LANG']['tl_content']['jobsLocationShowAll'] = ['Option „Alle“ anzeigen', 'Zusätzlich einen Filter-Link für alle Standorte anzeigen.'];
