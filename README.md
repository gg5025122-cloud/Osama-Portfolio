# Osama Mohammed Naji Sharyan | Portfolio

A bilingual personal portfolio and administration system
developed using Laravel, Blade, Tailwind CSS and JavaScript.

## Project Overview

The application provides a public portfolio website
and a protected administrator dashboard for managing
professional information, projects, skills, education,
certificates and contact messages.

## Technologies

- PHP 8.4
- Laravel 12
- Blade Template Engine
- SQLite
- Tailwind CSS 4
- JavaScript
- Vite
- Chart.js
- Lucide Icons
- Flatpickr
- Laravel Herd

## Public Portfolio

- Professional profile
- Biography and personal information
- Skills and technologies
- Projects and project details
- Project image gallery
- Professional experiences
- Education
- Certificates
- Social links
- Contact form
- Resume download

## Administrator Dashboard

- Statistics and analytics
- Profile management
- Category management
- Technology management
- Skill management
- Project management
- Project gallery management
- Experience management
- Education management
- Certificate management
- Social link management
- Contact message management
- Website settings

## User Interface

- Responsive design
- Light theme
- Dark theme
- System theme
- Arabic and English languages
- RTL and LTR support
- Localized validation messages
- Localized dates
- Localized pagination
- Persistent language and theme preferences

## Security Features

- Administrator authentication
- Authorization middleware
- Server-side input validation
- CSRF protection
- Password hashing
- Authentication rate limiting
- Session regeneration
- Generic authentication failure responses
- File upload validation
- HTTPS support

## Project Structure

```text
app/
    Console/
    Http/
        Controllers/
        Middleware/
        Requests/
    Models/

bootstrap/

config/

database/
    factories/
    migrations/
    seeders/

lang/
    ar/
    ar.json

public/

resources/
    css/
    js/
    views/
        auth/
        components/
        dashboard/
        layouts/
        partials/
        portfolio/

routes/

storage/

tests/
```

## Installation

Requirements:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite

Install PHP dependencies:

```bash
composer install
```

Create the environment file on Windows:

```powershell
if (!(Test-Path .env)) {
    Copy-Item .env.example .env
}
```

Generate an application key for a new installation:

```bash
php artisan key:generate
```

Set the database connection in the environment file:

```dotenv
DB_CONNECTION=sqlite
```

Create the SQLite database if it does not exist:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
```

Run database migrations:

```bash
php artisan migrate
```

Create the public storage link:

```bash
php artisan storage:link
```

Install and build frontend dependencies:

```bash
npm ci
npm run build
```

Create an administrator account:

```bash
php artisan portfolio:create-admin
```

For command options:

```bash
php artisan portfolio:create-admin --help
```

## Running with Laravel Herd

Local application URL (based on the project folder name inside Herd):

```text
https://osama-sharyan-portfolio.test
```

Administrator login:

```text
/login
```

Administrator dashboard:

```text
/dashboard
```


> If the project directory still has its previous name, rename the folder inside your Herd directory and run `herd link` if needed.

## Testing

Run the automated test suite:

```bash
php artisan test
```

Recorded test results:

- 22 successful tests
- 120 assertions

The tests cover authentication, authorization,
language switching, logout, contact messages,
settings, categories and selected project operations.

## Dependency Auditing

```bash
composer audit --locked
npm audit
```

## Production Configuration

Before public deployment:

- Disable application debugging.
- Use HTTPS.
- Configure secure session cookies.
- Protect application credentials.
- Configure a production database and backups.
- Configure appropriate logging.
- Review dependencies regularly.

Never commit the .env file or application encryption key
to a public repository.

## Author

Osama Mohammed Naji Sharyan (أسامة محمد ناجي شريان)

Personal Portfolio and Portfolio Management System
Everything up-to-date