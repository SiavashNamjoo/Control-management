# Site Management Panel

A professional Laravel-based Site Management Panel with layered architecture.

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm

## Installation

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure
4. Run `php artisan key:generate`
5. Run `php artisan migrate`
6. Run `php artisan db:seed`
7. Run `php artisan storage:link` (for logo, banner, product uploads)
8. Run `npm install && npm run build`

## Admin Panel

Access the admin panel at `/admin` after logging in.

## Structure

See the plan document for the complete architecture and file structure.
