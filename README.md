# WarungKu

### Simple Store Price Management Application

WarungKu is a web-based application designed to help small store owners manage product information, quickly search selling prices, and track price changes in one place.

Built with Laravel, WarungKu focuses on simplicity, usability, and efficient price management for everyday store operations.

## Features

- **Dashboard** — Centralized dashboard with quick access to application features.
- **Product Management** — Create, view, update, and delete products.
- **Category Management** — Organize products into categories.
- **Product Search** — Quickly find products and their selling prices.
- **Price Management** — Update product selling prices.
- **Price History** — Automatically track product price changes.
- **Quick Add** — Add products quickly using simple text input, such as `Minyak Goreng 15k`.
- **Quick Price Update** — Update existing product prices through Quick Add.
- **Authentication** — Login-protected access with public registration disabled.
- **Dark Mode** — Light and dark theme support.

## Tech Stack

| Technology      | Purpose                      |
| --------------- | ---------------------------- |
| PHP 8.3         | Backend programming language |
| Laravel 12      | Backend framework            |
| MySQL / MariaDB | Database                     |
| Blade           | Server-side templating       |
| Tailwind CSS    | UI styling                   |
| JavaScript      | Frontend interactions        |
| Vite            | Frontend asset bundling      |

## Installation

### Prerequisites

- PHP 8.3 or later
- Composer
- Node.js and npm
- MySQL or MariaDB

### Setup Instructions

1. Clone the repository:

    ```bash
    git clone https://github.com/baji-8/warungku.git
    cd warungku
    ```

2. Install PHP dependencies:

    ```bash
    composer install
    ```

3. Install frontend dependencies:

    ```bash
    npm install
    ```

4. Create the environment file:

    ```bash
    copy .env.example .env
    ```

5. Configure your database credentials in `.env`.

6. Generate the application key:

    ```bash
    php artisan key:generate
    ```

7. Run database migrations:

    ```bash
    php artisan migrate
    ```

8. Build frontend assets:

    ```bash
    npm run build
    ```

9. Start the Laravel development server:

    ```bash
    php artisan serve
    ```

10. Open the application:

    `http://127.0.0.1:8000`

## Account Setup

Public registration is disabled.

An administrator must create user accounts manually using Laravel Tinker:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'password' => \Illuminate\Support\Facades\Hash::make('your-secure-password'),
]);
```

## Project Status

WarungKu is an ongoing personal portfolio project.

## License

This project is intended for portfolio and educational purposes.
