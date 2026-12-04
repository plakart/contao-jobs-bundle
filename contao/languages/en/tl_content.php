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
$GLOBALS['TL_LANG']['tl_content']['plakartjobs_legend'] = 'Job settings';

// Fields
$GLOBALS['TL_LANG']['tl_content']['jumpTo'] ??= ['Redirect page', 'Please choose the page to which visitors will be redirected when clicking a job offer.'];
$GLOBALS['TL_LANG']['tl_content']['jobsCategories'] = ['Filter by categories', 'Only show job offers from the selected categories.'];
$GLOBALS['TL_LANG']['tl_content']['jobsSortBy'] = ['Sort by', 'Please choose the sort order of the job offers.'];

// References
$GLOBALS['TL_LANG']['tl_content']['sortByOptions'] = [
    'date_asc'  => 'Date ascending',
    'date_desc' => 'Date descending',
    'name_asc'  => 'Title ascending (A–Z)',
    'name_desc' => 'Title descending (Z–A)',
];

$GLOBALS['TL_LANG']['tl_content']['jobsFeatured'] = ['Featured jobs', 'Here you can choose how featured job offers are handled.'];
$GLOBALS['TL_LANG']['tl_content']['jobsFeaturedOptions'] = [
    'all_items' => 'Show all jobs',
    'featured' => 'Show featured jobs only',
    'unfeatured' => 'Skip featured jobs',
];

// Category exclusion and location filter
$GLOBALS['TL_LANG']['tl_content']['plakartjobs_filter_legend'] = 'Location filter';
$GLOBALS['TL_LANG']['tl_content']['jobsCategoriesExclude'] = ['Exclude categories', 'Do not show job offers from the selected categories. Jobs without a category are always shown.'];
$GLOBALS['TL_LANG']['tl_content']['jobsLocationFilter'] = ['Locations in the filter', 'These locations are shown as a filter above the list. Change the order via drag and drop. Without a selection no filter is shown.'];
$GLOBALS['TL_LANG']['tl_content']['jobsLocationDefault'] = ['Default location', 'This location is active as long as the visitor has not selected one. Without a selection the first location of the filter (or "All", if enabled) is used.'];
$GLOBALS['TL_LANG']['tl_content']['jobsLocationShowAll'] = ['Show "All" option', 'Additionally show a filter link for all locations.'];
