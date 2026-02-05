<?php
/**
 * This script serves as the API endpoint for user registration.
 * It receives user data in JSON format, validates it, hashes the password,
 * and inserts the new user into the database.
 */

// Set the HTTP response header to 'Content-Type: application/json'.
// This informs the client that the response from this script will be in JSON format.
header('Content-Type: application/json');

// Include the database connection script. This makes the $pdo object available.
// 'require_once' is used to prevent multiple inclusions and will halt the script if the file is missing.
require_once __DIR__ . '/database.php';

// --- Main Logic ---

// --- 1. Verify HTTP Method ---
// This script should only process POST requests. This is a standard RESTful practice.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // If the request method is not POST, send a 405 Method Not Allowed response.
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST method is accepted.']);
    exit(); // Stop the script.
}

// --- 2. Get and Decode JSON Input ---
// 'php://input' is a read-only stream that allows you to read raw data from the request body.
// This is the standard way to get the body of a request, especially for JSON or XML data.
$json_data = file_get_contents('php://input');
// 'json_decode' converts the JSON string into a PHP variable.
// The second argument 'true' makes it return an associative array instead of an object.
$data = json_decode($json_data, true);

// --- 3. Validate Input Data ---
// It's crucial to validate that all required data has been sent and is not empty.
if (!isset($data['username']) || !isset($data['email']) || !isset($data['password']) || 
    empty($data['username']) || empty($data['email']) || empty($data['password'])) {
    // If validation fails, send a 400 Bad Request response, as the client sent invalid data.
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Username, email, and password are required.']);
    exit();
}

// Assign the validated data to variables for easier use.
$username = $data['username'];
$email = $data['email'];
$password = $data['password'];

// --- 4. Hash the Password ---
// Storing plain-text passwords in a database is a major security risk.
// 'password_hash()' creates a strong, salted hash of the password.
// 'PASSWORD_DEFAULT' is recommended as it will be updated automatically when newer, stronger hashing algorithms are added to PHP.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// --- 5. Insert into Database ---
try {
    // The SQL query to insert a new user into the 'users' table.
    // Using named placeholders (e.g., :username) is a key part of using prepared statements
    // to prevent SQL injection attacks.
    $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    
    // Prepare the SQL statement for execution. This separates the query structure from the data.
    $stmt = $pdo->prepare($sql);
    
    // Execute the prepared statement by passing an array of the actual values.
    // PDO safely binds these values to the placeholders in the query.
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $hashed_password // The secure, hashed password is stored, not the original.
    ]);

    // If the execution is successful, send a 201 Created response.
    // This is the standard HTTP status code for a successful creation of a new resource.
    http_response_code(201);
    echo json_encode(['success' => true, 'message' => 'User registered successfully.']);

} catch (\PDOException $e) {
    // If the 'execute' call fails, a PDOException is thrown and caught here.
    
    // Check the error code. '23000' is the standard SQLSTATE code for an integrity constraint violation.
    // This typically happens if the 'username' or 'email' column has a UNIQUE constraint in the database
    // and the user tries to register with a value that already exists.
    if ($e->getCode() == 23000) {
        // If it's a duplicate entry error, send a 409 Conflict response.
        // This gives specific feedback to the frontend that the chosen username or email is taken.
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Username or email already exists.']);
    } else {
        // For any other type of database error (e.g., connection lost, syntax error),
        // send a generic 500 Internal Server Error response.
        http_response_code(500);
        // It's good practice to log the detailed error message ($e->getMessage()) on the server,
        // but avoid sending it to the client in a production environment to prevent leaking sensitive information.
        echo json_encode(['success' => false, 'message' => 'Database error during registration.']);
    }
}
?>