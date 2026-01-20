# Car Sales Platform

A full-stack vehicle inventory management system built with Laravel, Vue.js, and Inertia.js.

## Features

- Public vehicle gallery with detailed views
- Admin dashboard for inventory management
- Complete CRUD operations for vehicles
- User authentication
- Responsive design with Tailwind CSS
- Image upload support

## Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

## Installation

1. Install dependencies:
```bash
composer install
npm install
```

2. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

3. Set up database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. Run migrations:
```bash
php artisan migrate
```

5. Create storage link:
```bash
php artisan storage:link
```

6. Seed admin user (optional):
```bash
php artisan db:seed --class=AdminUserSeeder
```

## Development

Start the development servers:

```bash
# Terminal 1 - Asset bundler
npm run dev

# Terminal 2 - Application server
php artisan serve
```

Visit `http://localhost:8000`

## Admin Access

Default credentials (after running AdminUserSeeder):
- Email: admin@carsales.com
- Password: password

## Production Build

```bash
npm run build
```
