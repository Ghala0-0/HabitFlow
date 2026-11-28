<?php
if (!function_exists('getDbConnection')) {
    function getDbConnection(): mysqli {
        $servername = "127.0.0.1";
        $username   = "root";
        $password   = "";
        $dbname     = "webhabit";

        $cacheFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'habitflow_db_port.txt';
        $portsToTry = [3306, 3406, 3307];

        if (file_exists($cacheFile)) {
            $cachedPort = (int)trim((string)file_get_contents($cacheFile));
            if ($cachedPort > 0) {
                try {
                    $c = @new mysqli($servername, $username, $password, $dbname, $cachedPort);
                    if (!$c->connect_error) {
                        return $c;
                    }
                } catch (Throwable $e) {
                    // Fallback to port probing
                }
            }
        }

        foreach ($portsToTry as $port) {
            try {
                $c = @new mysqli($servername, $username, $password, $dbname, $port);
                if (!$c->connect_error) {
                    @file_put_contents($cacheFile, (string)$port);
                    return $c;
                }
            } catch (Throwable $e) {
                continue;
            }
        }

        die("Database connection failed. Please ensure MySQL/MariaDB is running and 'webhabit' database is imported.");
    }
}

$conn = getDbConnection();
?>
