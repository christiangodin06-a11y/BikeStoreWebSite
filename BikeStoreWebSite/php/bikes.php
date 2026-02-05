<?php
/**
 * This script serves as the API endpoint for fetching bike data.
 * It connects to the database, retrieves a list of bikes, and returns them as a JSON object.
 * It can also filter the results based on a search term provided in the URL.
 */

// Set the HTTP response header to 'Content-Type: application/json'.
// This tells the client (e.g., the browser's fetch API) that the response is in JSON format,
// so it can parse it automatically.
header('Content-Type: application/json');

// Include the database connection script.
// 'require_once' is used to ensure the database connection logic is included only one time.
// If the 'database.php' file cannot be found, it will cause a fatal error and stop the script,
// which is desired behavior since this script cannot function without a database connection.
// '__DIR__' is a magic constant that gives the directory of the current file, making the path reliable.
require_once __DIR__ . '/database.php';

// --- Main Logic ---

try {
    // Check if a 'search' parameter exists in the URL's query string (e.g., bikes.php?search=Mountain).
    // The null coalescing operator '??' provides a default empty string if the parameter is not set.
    $searchTerm = $_GET['search'] ?? '';

    if (!empty($searchTerm)) {
        // If a search term is provided, prepare a SQL query to filter bikes.
        // The 'LIKE' operator with '%' wildcards is used to find partial matches in the name or description.
        // Using prepared statements (with '?') is a critical security measure to prevent SQL injection attacks.
        $sql = "SELECT id, name, description, price, image_path FROM bikes WHERE name LIKE ? OR description LIKE ?";
        $stmt = $pdo->prepare($sql);
        
        // Execute the prepared statement, binding the search term to the placeholders ('?').
        // The term is wrapped in '%' to match any text before or after the term.
        $stmt->execute(["%$searchTerm%", "%$searchTerm%"]);
    } else {
        // If no search term is provided, prepare a simple query to select all bikes.
        $sql = "SELECT id, name, description, price, image_path FROM bikes";
        $stmt = $pdo->query($sql); // For a simple query without parameters, 'query' can be used directly.
    }
    
    // Fetch all the rows from the executed statement into an associative array.
    // PDO::FETCH_ASSOC (the default) means the array is indexed by column names (e.g., $bikes[0]['name']).
    $bikes = $stmt->fetchAll();
    
    // Encode the results into a JSON object and send it as the response.
    // The response is structured with a 'success' flag and a 'data' property containing the array of bikes.
    // This consistent format is helpful for the frontend JavaScript to process.
    echo json_encode(['success' => true, 'data' => $bikes]);

} catch (\PDOException $e) {
    // If any part of the database interaction within the 'try' block fails, a PDOException is thrown.
    // The 'catch' block catches this exception, preventing the script from crashing and exposing detailed errors.
    
    // Set the HTTP response code to 500 to indicate a server-side error.
    http_response_code(500);
    
    // Send a JSON response with a failure message.
    // In a production environment, you might want to log the detailed error ($e->getMessage())
    // but only show a generic error message to the user for security reasons.
    echo json_encode([
        'success' => false,
        'message' => 'Database query failed: ' . $e->getMessage() // Shows detailed error for development
    ]);
}
?>