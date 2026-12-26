# Assignment 2: Online Application / Registration Form (HTML, CSS, JS, jQuery & PHP)

A full web application that accepts user registration details, validates inputs on the client (jQuery) and server (PHP), and prints/displays a formatted, print-ready Application Confirmation Receipt on submission.

## Files Included
- `index.html` – Registration form with HTML5 semantic structure.
- `style.css` – Responsive styling, Dark/Light mode, and `@media print` styles.
- `script.js` – jQuery validation, character counter, phone digit filter, and theme toggle.
- `submit.php` – PHP backend that sanitizes input, generates an Application ID & IST timestamp, and displays the formatted confirmation page.
- `Dockerfile` – Ready-to-deploy Docker configuration for **Render**.

## Deploy on Render (Free Cloud Hosting)
1. Push this folder to a new public GitHub repository (e.g., `registration-form-php`).
2. Go to **https://render.com** -> **New +** -> **Web Service**.
3. Connect your GitHub repository.
4. Render will automatically detect the `Dockerfile` (Runtime: **Docker**).
5. Select the **Free** instance type and click **Create Web Service**.
