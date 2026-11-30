<?php
/** Copy this file to config.php, then set your own database connection values. */

define('ORG_NAME', 'Salone Mobility Authority');
define('ORG_TAGLINE', 'Moving Sierra Leone forward');
define('ORG_SHORT', 'SMA');
define('ORG_EMAIL', 'hello@salonemobility.gov.sl');

define('DB_HOST', 'localhost');
define('DB_NAME', 'sl_portal_recovered');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_AUTO_CREATE', true);

define('STUDENT_FIRST', 'Joe');
define('STUDENT_LAST', 'Nassar');
define('STUDENT_PROGRAM', 'BSEM2103');
define('STUDENT_SEMESTER', 'Semester 5');
define('STUDENT_ID', getenv('SMA_STUDENT_ID') ?: '');
define('FOOTER_YEAR', '2026');
define('LOGO_PATH', 'assets/img/sma-mark.svg');
