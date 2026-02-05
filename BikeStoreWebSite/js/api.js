/**
 * This file contains functions for interacting with the backend API.
 * It provides a standardized way to make requests to the server
 * and handle responses, separating the API logic from the main application code.
 */

// Defines the base URL for all API endpoints. This makes it easy to change if the backend path is updated.
const API_BASE_URL = 'php/';

/**
 * Fetches the list of bikes from the server.
 * It can optionally filter the bikes based on a search term.
 * @param {string} searchTerm - The term to search for. If empty, all bikes are fetched.
 * @returns {Promise<Object>} A promise that resolves to the server's JSON response. 
 *                            The expected format is { success: boolean, data: Array, message?: string }.
 */
async function getBikes(searchTerm = '') {
    try {
        // Constructs the full URL for the API request, including the search term as a query parameter.
        // encodeURIComponent ensures that special characters in the search term are handled correctly.
        const response = await fetch(`${API_BASE_URL}bikes.php?search=${encodeURIComponent(searchTerm)}`);
        
        // Checks if the HTTP response status is successful (e.g., 200 OK).
        if (!response.ok) {
            // If the server returns an error status (like 404 or 500), an error is thrown to be caught by the catch block.
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Parses the JSON response from the server and returns it.
        return await response.json();
    } catch (error) {
        // Logs the detailed error to the developer console for debugging.
        console.error("Could not fetch bikes:", error);
        
        // Returns a standardized error object to the part of the app that called this function.
        // This prevents the application from crashing and allows for graceful error handling.
        return { success: false, message: 'Could not fetch bikes. Check the console for details.' };
    }
}

/**
 * Registers a new user by sending their details to the backend.
 * @param {Object} userData - A plain JavaScript object containing the user's details (username, email, password).
 * @returns {Promise<Object>} A promise that resolves to the server's JSON response, indicating success or failure.
 */
async function registerUser(userData) {
    try {
        // Sends a POST request to the register.php endpoint.
        const response = await fetch(`${API_BASE_URL}register.php`, {
            method: 'POST', // Specifies the HTTP method.
            headers: {
                // This header tells the server that the request body is in JSON format.
                'Content-Type': 'application/json'
            },
            // Converts the JavaScript userData object into a JSON string to be sent in the request body.
            body: JSON.stringify(userData)
        });
        
        // Parses the JSON response from the server and returns it.
        return await response.json();
    } catch (error) {
        // Logs network or other unexpected errors to the console.
        console.error("Could not register user:", error);
        
        // Returns a standardized error object for the frontend to handle.
        return { success: false, message: 'A network error occurred during registration.' };
    }
}
