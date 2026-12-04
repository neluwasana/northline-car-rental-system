
<h3>Technologies Used</h3>

<p align="left">
  <img src="https://skillicons.dev/icons?i=laravel,php,mysql,html,css,js,bootstrap,git,github,vscode" />
</p>

<h3>Template Engine</h3>

<p align="left">
  <img src="https://img.shields.io/badge/Blade-Template%20Engine-red?style=for-the-badge&logo=laravel&logoColor=white" />
</p>

<h3>Database Tool</h3>

<p align="left">
  <img src="https://img.shields.io/badge/MySQL-Workbench-blue?style=for-the-badge&logo=mysql&logoColor=white" />
</p>

<p align="left">
<img src="https://img.shields.io/badge/Blade-Template%20Engine-red?style=for-the-badge&logo=laravel&logoColor=white" />
</p>


# Northline Car Rental System

A web-based car rental management system developed for **Northline Rentals, Sri Lanka**, using Laravel.

## About the Project

Northline Car Rental System is designed to make vehicle rental management easier. Customers can explore available vehicles, view vehicle details, and submit rental requests through the website. Administrators can manage vehicles and their information through a dedicated admin panel.

## Features

- Browse vehicles by category.
- View vehicle images, details, features, and daily rental rates.
- Admin login and authentication.
- Add, edit, and delete vehicle details.
- Manage vehicle categories and availability.
- Submit rental requests without customer registration.
- Email notifications for rental requests.
- Contact form with email notifications.
- Responsive website design.

## Vehicle Categories

- Cars
- SUVs
- Luxury Cars
- Vans
- Buses
- Motorcycles
- Wedding Cars

## Technologies Used

- PHP
- Laravel
- Laravel Blade
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap / CSS framework (if used)

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/neluwasana/northline-car-rental-system.git
   ```

2. Navigate to the project directory:

   ```bash
   cd northline-car-rental-system
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Install frontend dependencies:

   ```bash
   npm install
   ```

5. Create the environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, use:

   ```powershell
   Copy-Item .env.example .env
   ```

6. Generate the application key:

   ```bash
   php artisan key:generate
   ```

7. Configure your MySQL database and email SMTP settings in `.env`.

8. Run database migrations:

   ```bash
   php artisan migrate --seed
   ```

9. Build frontend assets:

   ```bash
   npm run build
   ```

10. Start the Laravel development server:

    ```bash
    php artisan serve
    ```

11. Open `http://127.0.0.1:8000` in your browser.

## Database

The project uses MySQL. Configure your database credentials in the `.env` file before running migrations.

## Security

- Environment credentials are excluded from Git.
- Never commit `.env` or private SMTP credentials.
- Configure your own database and email settings before running the project.

## Developer

**Nelu Wasana Wijesinghe**

GitHub: [neluwasana](https://github.com/neluwasana)
