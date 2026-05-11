<?php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', ''); // Assicurati che la password sia corretta per il tuo ambiente
define('DB_NAME', 'orologeriadrusian');

/**
 * Connessione al database
 * 
 * @return PDO
 */
function dbConnection()
{
    try {
        $dsn = 'mysql:dbname=' . DB_NAME . ';host=' . DB_HOST . ';port=' . DB_PORT;
        return new PDO($dsn, DB_USER, DB_PASS);
    } catch (PDOException $e) {
        echo 'mysql error: ' . $e->getMessage();
        die();
    }
}
