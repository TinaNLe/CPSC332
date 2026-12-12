<?php
// ---------------------------------------------------------------------------
// Database settings.
//
// 1. Copy this file to config.php in this same folder.
// 2. Fill in the account the team picked on the department server.
//
// config.php is listed in .gitignore, so the password never goes to GitHub.
// Upload config.php to the server by hand along with the other files.
// ---------------------------------------------------------------------------

define('DB_HOST', 'localhost');        // the MySQL host on the department server
define('DB_USER', 'your_account');     // from "Check Your Accounts" on Canvas
define('DB_PASS', 'your_password');
define('DB_NAME', 'your_database');    // often the same as the account name
