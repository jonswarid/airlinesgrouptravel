<?php
// Configuration.
//
// db_driver 'sqlite' = zero-setup local mode (a file at data/site.sqlite, created automatically).
// db_driver 'mysql'  = production mode: import database/database.sql and fill in the db_* values.
return [
    'base_url'    => '',            // leave empty for auto-detect (works for php -S, XAMPP, WAMP, subfolders)
    'db_driver'   => 'sqlite',      // 'sqlite' or 'mysql'
    'sqlite_path' => __DIR__ . '/../data/site.sqlite',
    'db_host'     => 'localhost',
    'db_name'     => 'CHANGE_ME',
    'db_user'     => 'CHANGE_ME',
    'db_pass'     => '',
    'install_key' => 'CHANGE_TO_A_LONG_RANDOM_SECRET', // only used by install.php in mysql mode
    'pretty_urls' => true,
];
