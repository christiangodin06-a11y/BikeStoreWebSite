<?php
/**
 * This script is dedicated to establishing and configuring the connection to the MySQL database.
 * It creates a PDO (PHP Data Objects) instance that can be reused by other PHP scripts.
 * By centralizing the connection logic here, we avoid duplicating code and make it easy
 * to manage database credentials in one place.
 */

// --- Database Connection Details ---
// These are the credentials for connecting to the database.
// It's common to use environment variables for these in a production setting for better security.
$host = '127.0.0.1';       // Database server IP or hostname. '127.0.0.1' is often faster than 'localhost'.
$dbname = 'assignment2';   // The name of the specific database to use.
$username = 'root';        // The database user's name. 'root' is the default administrator in XAMPP.
$password = '';            // The database user's password. It's blank by default in XAMPP, which is insecure for production.
$charset = 'utf8mb4';      // The character set to use. 'utf8mb4' is recommended as it supports a full range of Unicode characters, including emojis.

// --- PDO Connection Setup ---

// Initialize the global PDO connection object to null. It will be assigned the connection object inside the try block.
$pdo = null;

// The DSN (Data Source Name) string combines the database driver, host, database name, and character set.
// This string provides PDO with all the information it needs to connect.
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// An array of options to configure the PDO connection's behavior.
$options = [
    // PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION: This is a crucial setting. It tells PDO to
    // throw a PDOException if a database error occurs, which can be caught in a try/catch block.
    // Without this, PDO would only issue a warning, making error handling more difficult.
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

    // PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC: This sets the default fetch style for all
    // statements. 'FETCH_ASSOC' returns rows as an associative array where the keys are the column names.
    // This is generally more intuitive than the default (which returns both numeric and associative keys).
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // PDO::ATTR_EMULATE_PREPARES => false: This option disables emulation of prepared statements
    // and forces PDO to use native prepared statements provided by the database driver. This is a best
    // practice for security (helps prevent SQL injection) and can sometimes be more efficient.
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// --- Attempt Connection ---

try {
    // This is where the actual connection to the database is made by creating a new PDO object.
    // The DSN, username, password, and options are passed to the constructor.
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    // If the 'new PDO(...)' call fails for any reason (e.g., wrong password, database server is down),
    // a PDOException is thrown and caught here.
    
    // Set the HTTP response code to 500 (Internal Server Error) to signal a critical failure.
    http_response_code(500);
    
    // Output a JSON-formatted error message. This is useful for AJAX/fetch calls from the frontend,
    // as it provides a structured error response that can be easily parsed by JavaScript.
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    
    // exit() immediately terminates the script. This is important because any script that includes
    // this file should not continue if the database connection could not be established.
    exit();
}

// If the script reaches this point, the connection was successful. The '$pdo' object is now
// a valid, configured PDO connection instance, ready to be used by any script that includes this file.
?>