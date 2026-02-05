/**
 * This file contains the main application logic for the frontend.
 * It handles user interactions, dynamic content rendering, and form validation.
 * It runs after the DOM is fully loaded to ensure all HTML elements are available.
 */

// This event listener waits for the HTML document to be completely loaded and parsed
// before running the enclosed script. This is crucial to prevent errors from trying
// to access DOM elements that have not yet been created.
document.addEventListener('DOMContentLoaded', () => {
    
    // --- DOM Element References ---
    // Gets references to key elements in the HTML that the script will interact with.
    // This is more efficient than repeatedly searching for them.
    const bikeContainer = document.getElementById('bike-container'); // For displaying bikes on index.html
    const registrationForm = document.getElementById('registration-form'); // The form on signUpForm.html
    const searchInput = document.getElementById('search-input'); // The search bar on index.html

    // --- Bike Catalog Logic (runs only on index.html) ---
    // This block of code only executes if the bike container and search input are present on the page,
    // which means it will only run on index.html.
    if (bikeContainer && searchInput) {
        loadBikes(); // Fetches and displays all bikes when the page first loads.
        
        // Adds an event listener to the search input for real-time filtering.
        // The 'input' event fires every time the user types in the search box.
        searchInput.addEventListener('input', () => {
            loadBikes(searchInput.value); // Reloads the bike list with the current search term.
        });
        
        searchInput.style.display = ''; // Ensures the search bar is visible.
    }

    // --- Registration Form Logic (runs only on signUpForm.html) ---
    // This block only executes if the registration form is present on the page,
    // so it will only run on signUpForm.html.
    if (registrationForm) {
        // Adds an event listener to the form's 'submit' event.
        registrationForm.addEventListener('submit', handleRegistration);
    }


    // --- Functions ---

    /**
     * Fetches bikes from the API using the getBikes function from api.js
     * and then calls renderBikes to display them on the page.
     * @param {string} searchTerm - The search term to filter bikes. Defaults to an empty string to load all bikes.
     */
    async function loadBikes(searchTerm = '') {
        const response = await getBikes(searchTerm); // Calls the API function
        renderBikes(response); // Renders the results to the DOM
    }

    /**
     * Renders the list of bikes into the bikeContainer element.
     * It clears the container first and then dynamically creates and appends HTML for each bike.
     * @param {Object} response - The API response object, expected to have { success, data, message }.
     */
    function renderBikes(response) {
        bikeContainer.innerHTML = ''; // Clears any previous content to prevent duplication.
        
        // If the API call was not successful, or if no data was returned, display a message.
        if (!response.success || !response.data || response.data.length === 0) {
            bikeContainer.innerHTML = `<p>${response.message || 'No bikes found.'}</p>`;
            return;
        }

        // Iterates over the array of bike objects received from the API.
        response.data.forEach(bike => {
            const bikeDiv = document.createElement('div'); // Creates a new <div> for the bike.
            bikeDiv.className = 'bike-item'; // Assigns a class for styling.
            
            // Sets the inner HTML of the div with the bike's information.
            // escapeHTML is used on all dynamic data to prevent Cross-Site Scripting (XSS) attacks.
            bikeDiv.innerHTML = `
                <h3>${escapeHTML(bike.name)}</h3>
                <img src="${escapeHTML(bike.image_path)}" alt="${escapeHTML(bike.name)}">
                <p>${escapeHTML(bike.description)}</p>
                <p><strong>Price:</strong> $${escapeHTML(bike.price)}</p>
            `;
            bikeContainer.appendChild(bikeDiv); // Appends the new div to the container.
        });
    }

    /**
     * Handles the submission of the registration form.
     * It prevents the default browser submission, validates the form,
     * sends the data to the API, and displays feedback to the user.
     * @param {Event} event - The form submission event object.
     */
    async function handleRegistration(event) {
        event.preventDefault(); // Stops the browser from reloading the page on form submission.
        
        // Clears any previous success or error messages to provide fresh feedback.
        const successMessage = document.getElementById('form-success');
        successMessage.textContent = '';
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

        // If the form fields are not valid, stop the submission process.
        if (!validateForm()) {
            return;
        }

        // Collects the user's input into a simple JavaScript object.
        const userData = {
            username: document.getElementById('username').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        };

        // Calls the registerUser function from api.js to send the data to the server.
        const result = await registerUser(userData);
        
        // Handles the response from the server.
        if (result.success) {
            successMessage.textContent = result.message; // Shows a success message.
            registrationForm.reset(); // Clears the form fields.
        } else {
            // Displays a specific error message from the server (e.g., "Username already exists").
            const emailError = document.getElementById('email-error');
            emailError.textContent = result.message || 'An unknown error occurred.';
        }
    }

    /**
     * Validates all fields in the registration form before submission.
     * It checks for empty fields, valid email format, and password requirements.
     * @returns {boolean} - True if the form is valid, false otherwise.
     */
    function validateForm() {
        let isValid = true; // Assume the form is valid initially.
        
        // Clear previous error messages
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        document.getElementById('form-success').textContent = '';

        // Get values from the form fields
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm-password').value;

        // Perform validation checks
        if (username === '') {
            document.getElementById('username-error').textContent = 'Username is required.';
            isValid = false;
        }
        if (email === '' || !/^\S+@\S+\.\S+$/.test(email)) {
            document.getElementById('email-error').textContent = 'Please enter a valid email address.';
            isValid = false;
        }
        if (password.length < 8) {
            document.getElementById('password-error').textContent = 'Password must be at least 8 characters long.';
            isValid = false;
        }
        if (password !== confirmPassword) {
            document.getElementById('confirm-password-error').textContent = 'Passwords do not match.';
            isValid = false;
        }
        return isValid; // Return the final validation status.
    }

    /**
     * A utility function to sanitize strings before inserting them into the DOM.
     * This is a crucial security measure to prevent XSS attacks by converting
     * potentially malicious HTML characters into their safe text equivalents.
     * @param {string} str - The string to escape.
     * @returns {string} - The sanitized, HTML-safe string.
     */
    function escapeHTML(str) {
        if (str === null || str === undefined) return '';
        // A robust way to escape HTML: create a text node, which automatically handles special characters.
        const p = document.createElement('p');
        p.textContent = str;
        return p.innerHTML; // Reading innerHTML will return the escaped string.
    }
});
