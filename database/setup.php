<?php

if (PHP_SAPI !== 'cli') {
    exit('Run this script from the terminal.');
}

require dirname(__DIR__) . '/src/DB.php';
$db = (new App\DB())->connection();
$schema = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite' ? 'schema.sql' : 'mysql.sql';
$db->exec(file_get_contents(__DIR__ . '/' . $schema));
echo "Database ready. Existing records have been preserved.\n";
