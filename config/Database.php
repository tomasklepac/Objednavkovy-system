<?php

namespace App\Config;

/**
 * Database Class
 * ------------------
 * Provides database connection using PDO.
 * Implements the "Singleton" design pattern – the connection is created only once
 * and the same instance is used throughout the application.
 */
class Database {
    // Single instance of this class (singleton)
    private static $instance = null;

    // PDO object (actual database connection)
    private $pdo;

    /**
     * Constructor is private → cannot create instance using new from outside.
     * Connects to the database and stores the PDO object.
     */
    private function __construct() {
        // Database credentials are read from the .env file in the project root.
        // Defaults match a local XAMPP installation.
        $env = self::loadEnv(dirname(__DIR__) . '/.env');

        $host    = $env['DB_HOST'] ?? '127.0.0.1';           // database server
        $db      = $env['DB_NAME'] ?? 'objednavkovy_system'; // database name
        $user    = $env['DB_USER'] ?? 'root';                // database user
        $pass    = $env['DB_PASS'] ?? '';                    // database password
        $charset = $env['DB_CHARSET'] ?? 'utf8mb4';          // proper encoding for Czech and emoji

        // DSN = Data Source Name (string for PDO)
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        // PDO options
        $options = [
            // Errors will be thrown as exceptions (better for debugging)
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            // Results will be returned as associative arrays
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ];

        // Create the PDO object (database connection)
        $this->pdo = new \PDO($dsn, $user, $pass, $options);
        
        // Set character set for the connection
        $this->pdo->exec("SET NAMES utf8mb4");
    }

    /**
     * Reads KEY=VALUE pairs from a .env file.
     * Empty lines and lines starting with # are ignored.
     * Returns an empty array if the file does not exist.
     *
     * @param string $path
     * @return array
     */
    private static function loadEnv($path) {
        $values = [];
        if (!is_readable($path)) {
            return $values;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $value = trim($value);
            // Remove optional surrounding quotes
            if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && substr($value, -1) === $value[0]) {
                $value = substr($value, 1, -1);
            }
            $values[trim($key)] = $value;
        }
        return $values;
    }

    /**
     * Static method to get the single PDO instance
     *
     * @return PDO
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}
