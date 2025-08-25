# Project Setup Guide

This document provides step-by-step instructions to set up and run the Laravel project locally.

## Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL or another supported database
- Node.js and npm (for frontend assets)
- WAMP/XAMPP/LAMP stack (if on Windows, WAMP is recommended)

## Installation Steps

1. **Clone the Repository**
   ```
   git clone <git@github.com:jayyadav-955/E-Com.git>
   cd E-com-Task
   ```

2. **Install PHP Dependencies**
   ```
   composer install
   ```

3. **Install Node.js Dependencies**
   ```
   npm install
   ```

4. **Environment Configuration**
   - Copy `.env.example` to `.env`:
     ```
     cp .env.example .env
     ```
   - Update the `.env` file with your database credentials and other settings.

5. **Generate Application Key**
   ```
   php artisan key:generate
   ```

6. **Database Setup**
   - Create a database for the project.
   - Update `.env` with your database name, username, and password.
   - Run migrations:
     ```
     php artisan migrate
     ```
   - (Optional) Run seeders if available:
     ```
     php artisan db:seed
     ```

7. **Build Frontend Assets**
   ```
   npm run build
   ```
   - For development, you can use:
     ```
     npm run dev
     ```

8. **Serve the Application**
   ```
   php artisan serve
   ```
   - The application will be available at `http://localhost:8000`

## Troubleshooting
- If you encounter permission issues, ensure your storage and bootstrap/cache directories are writable:
  ```
  chmod -R 775 storage bootstrap/cache
  ```
- If you see missing dependencies, re-run `composer install` and `npm install`.
- For WAMP/XAMPP users, make sure Apache and MySQL services are running.

## Additional Notes
- For authentication scaffolding, Laravel Breeze is included (see composer.json). Run `php artisan breeze:install` if needed.
- Refer to the official [Laravel documentation](https://laravel.com/docs) for more details.

---
