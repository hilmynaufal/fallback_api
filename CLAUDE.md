# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 application (Laravel Framework 12.36.1) using PHP 8.2+, Vite for asset bundling, and Tailwind CSS 4.0 for styling. The project follows Laravel's standard MVC architecture and includes a modern frontend build system.

## Development Commands

### Initial Setup
```bash
composer setup
```
This runs the full setup: installs dependencies, copies .env, generates app key, runs migrations, and builds frontend assets.

### Development Server
```bash
composer dev
```
Runs concurrent processes for:
- Laravel development server (php artisan serve)
- Queue worker (php artisan queue:listen)
- Log viewer (php artisan pail)
- Vite development server (npm run dev)

All processes run together and will terminate together if one fails.

### Testing
```bash
composer test
```
Clears config cache and runs PHPUnit test suite.

Run specific test:
```bash
php artisan test --filter=TestName
```

Run specific test suite:
```bash
php artisan test tests/Unit
php artisan test tests/Feature
```

### Building Assets
```bash
npm run build    # Production build
npm run dev      # Development server with hot reload
```

### Database
```bash
php artisan migrate              # Run migrations
php artisan migrate:fresh        # Drop all tables and re-run migrations
php artisan migrate:fresh --seed # Re-run migrations with seeders
php artisan db:seed              # Run seeders
```

### Code Quality
```bash
vendor/bin/pint                  # Run Laravel Pint (code formatter)
vendor/bin/phpunit               # Run PHPUnit directly
```

### Artisan Commands
```bash
php artisan list                 # List all available commands
php artisan route:list           # Show all registered routes
php artisan tinker               # Interactive REPL
php artisan make:controller      # Create controller
php artisan make:model           # Create model
php artisan make:migration       # Create migration
php artisan make:seeder          # Create seeder
php artisan make:factory         # Create factory
```

## Architecture

### Configuration
- **Database**: SQLite by default (development), with support for MySQL/PostgreSQL
- **Queue**: Database driver (not sync)
- **Cache**: Database driver
- **Session**: Database driver
- **Mail**: Log driver (development)
- **Frontend**: Vite + Tailwind CSS 4.0

### Directory Structure
- `app/Http/Controllers/` - HTTP controllers
- `app/Models/` - Eloquent models
- `app/Providers/` - Service providers
- `routes/web.php` - Web routes (main route file)
- `routes/console.php` - Console routes
- `database/migrations/` - Database migrations
- `database/seeders/` - Database seeders
- `database/factories/` - Model factories for testing
- `tests/Feature/` - Feature tests
- `tests/Unit/` - Unit tests
- `resources/views/` - Blade templates
- `resources/js/` - JavaScript assets
- `resources/css/` - CSS assets

### Key Services
- **AppServiceProvider** (app/Providers/AppServiceProvider.php): Main service provider for application bootstrapping
- **User Model** (app/Models/User.php): Default authentication model with HasFactory and Notifiable traits

### Routes
Currently registered routes:
- `GET /` - Welcome page
- `GET /storage/{path}` - Local storage access (storage.local)
- `GET /up` - Health check endpoint

### Testing Environment
PHPUnit is configured to use:
- In-memory SQLite database
- Array cache/session drivers
- Sync queue connection
- Array mail driver
Tests are isolated from the development database.

## Vite Configuration

The project uses Vite for asset bundling with:
- Laravel Vite Plugin for integration
- Tailwind CSS 4.0 via @tailwindcss/vite plugin
- Entry points: `resources/css/app.css` and `resources/js/app.js`
- Hot module replacement enabled

## Common Workflows

### Adding a New Feature
1. Create migration: `php artisan make:migration create_feature_table`
2. Create model: `php artisan make:model Feature`
3. Create controller: `php artisan make:controller FeatureController`
4. Define routes in `routes/web.php`
5. Run migration: `php artisan migrate`
6. Write tests in `tests/Feature/`

### Working with Database
The project uses SQLite for development. Database file is `database/database.sqlite`. Migrations include:
- User authentication (users, password_reset_tokens, sessions)
- Cache table
- Jobs and failed jobs tables

### Frontend Development
When modifying frontend assets:
1. Run `npm run dev` for hot reload during development
2. Assets are defined in `resources/js/app.js` and `resources/css/app.css`
3. Run `npm run build` before deployment
4. Vite manifest is automatically handled by Laravel
