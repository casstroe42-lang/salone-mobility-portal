<?php
/**
 * config.php - one place to change the organisation, database and footer details.
 */

// ---- Fictional organization identity for the assignment ----
define('ORG_NAME',    'Salone Mobility Authority');
define('ORG_TAGLINE', 'Moving Sierra Leone forward');
define('ORG_SHORT',   'SMA');
define('ORG_EMAIL',   'hello@salonemobility.gov.sl');

// ---- Database (XAMPP defaults) ----
define('DB_HOST', 'localhost');
// Keep the inaccessible legacy database intact; the portal initializes this clean schema.
define('DB_NAME', 'sl_portal_recovered');
define('DB_USER', 'root');
define('DB_PASS', '');
// Local XAMPP can create the database. Set this to false on shared hosting,
// where the database must first be created in the hosting control panel.
define('DB_AUTO_CREATE', true);

// ---- Footer details: (c) First Last, Program, Semester, ID, Year ----
define('STUDENT_FIRST',    'Joe');
define('STUDENT_LAST',     'Nassar');
define('STUDENT_PROGRAM',  'BSEM2103');
define('STUDENT_SEMESTER', 'Semester 5');
// Keep student IDs out of public deployments by default. Set SMA_STUDENT_ID
// locally only if the assignment requires it to appear in the footer.
define('STUDENT_ID',       getenv('SMA_STUDENT_ID') ?: '');
define('FOOTER_YEAR',      '2026');

// Locally created identity mark; no external image download required.
define('LOGO_PATH', 'assets/img/sma-mark.svg');
