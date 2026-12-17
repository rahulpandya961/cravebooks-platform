# CraveBooks: Book Promotion Platform

A book promotion app built with **Laravel 13** (API + Sanctum auth) and **Vue 3** (Composition API) + Tailwind CSS, using MySQL. It has a public website plus Admin and Author dashboards with role-based access (Spatie Laravel Permission).

## Tech Stack

- **Backend:** Laravel 13, Sanctum, Spatie Laravel Permission
- **Frontend:** Vue 3 (Composition API), Vue Router, Pinia, Axios, Tailwind CSS v4
- **Database:** MySQL
- **Testing:** PHPUnit feature tests

## Requirements

- PHP 8.3+ and Composer
- Node.js 18+ and NPM
- MySQL 8.0+

## Setup

1. **Clone and install dependencies**
   ```bash
   git clone <your-repository-url>
   cd cravebooks-platform
   composer install
   npm install
   ```

2. **Configure the environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   On Windows Command Prompt, use `copy .env.example .env`.

   Create a MySQL database named `cravebooks`, then set these in `.env`:
   ```env
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cravebooks
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Mail settings are covered in the **Email Setup** section below. They are required for the admin reply feature.

3. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```
   This creates the roles, 1 admin, 2 sample authors, 4 promotion plans and sample books.

4. **Create the storage link (for cover images)**
   ```bash
   php artisan storage:link
   ```

5. **Start the app** (two terminals)
   ```bash
   php artisan serve
   npm run dev
   ```
   Open `http://127.0.0.1:8000`.

## Email Setup (required for admin replies)

When an admin replies to a contact inquiry, the reply is emailed to the user through SMTP. Create a free [Mailtrap](https://mailtrap.io) account, open your Email Testing inbox, and copy its SMTP credentials into `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="CraveBooks"
```

Then run `php artisan config:clear`. Sent replies appear in your Mailtrap inbox.

Quick check without SMTP: set `MAIL_MAILER=log` and the email content is written to `storage/logs/laravel.log` instead of being sent.

## Login Details

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@cravebooks.test` | `password123` |
| Author | `elena@cravebooks.test` | `password123` |
| Author | `marcus@cravebooks.test` | `password123` |

Authors can also register from the website.

## Running Tests

Tests use an in-memory SQLite database, so your MySQL data is not affected (`pdo_sqlite` must be enabled in PHP).

```bash
php artisan test
```