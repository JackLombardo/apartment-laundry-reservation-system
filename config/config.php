<?php
// Update these to match your local MySQL setup.
define("DB_HOST", "localhost");
define("DB_NAME", "laundry_system");
define("DB_USER", "root");
define("DB_PASS", "mysql");

// App settings
define("APP_TIMEZONE", "America/New_York");
date_default_timezone_set(APP_TIMEZONE);

// Optional fairness rule (can be adjusted or ignored)
define("MAX_ACTIVE_RESERVATIONS_PER_TENANT", 3);
