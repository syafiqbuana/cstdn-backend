# cstdn-backend

Laravel 12 backend with Filament admin panel.

## Overview

This is the backend API for the cstdn application, built with Laravel 12 and Filament 5. It provides RESTful endpoints for managing achievements, albums, members, and mentors, along with a complete admin interface.

## Features

- **Laravel 12** - Latest Laravel framework
- **Filament 5** - Admin panel for content management
- **REST API** - Full API for achievements, albums, members, mentors
- **Cloudinary** - Media storage and handling
- **Revalidation** - Automated cache revalidation system
- **Resource-based** - Following Laravel resource patterns

## Installation

```bash
# Clone the repository
git clone <repository-url>
cd cstdn-backend

# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Run seeders (optional)
php artisan db:seed

# Start development server
php artisan serve
# or use: npm run dev
```

## Configuration

### Environment Variables

Copy `.env.example` to `.env` and configure:

```
# Cloudinary
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret

# Revalidation
REVALIDATION_URL=https://your-revalidation-endpoint
REVALIDATION_SECRET=your_secret_key
```

### Filament Admin

Access the admin panel at `/admin`. The admin interface manages:
- Members
- Albums
- Achievements
- Mentors
- Site settings

## API Endpoints

### Members
- `GET /api/members` - List members with pagination
- `GET /api/members/{id}` - Get single member

### Achievements
- `GET /api/achievements` - List achievements ordered by year
- `GET /api/achievements/{id}` - Get single achievement

### Albums
- `GET /api/albums` - List albums ordered by date
- `GET /api/albums/{id}` - Get single album

### Mentors
- `GET /api/mentors` - List mentors ordered by ID (latest first)
- `GET /api/mentors/{id}` - Get single mentor

## Project Structure

```
app/
├── Filament/         # Admin panel resources
├── Http/             # Controllers and resources
├── Models/           # Eloquent models
├── Services/         # Business logic (RevalidationService)
├── Enums/            # PHP enums
└── Helpers/          # Custom helpers
```

## Testing

```bash
# Run PHPUnit tests
vendor/bin/pest

# Or with PHPUnit
vendor/bin/phpunit
```

## License

MIT License - see the [LICENSE](LICENSE) file for details.