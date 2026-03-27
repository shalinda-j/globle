# Jayalath Global - Education & Visa Consultancy Platform

## Overview
A comprehensive Laravel 12 web application for an education and visa consultancy (Jayalath Global). It includes a public-facing website and a Filament-based admin panel for content management.

## Tech Stack
- **Backend:** PHP 8.2 + Laravel 12
- **Admin Panel:** Filament v3 (with Filament Shield for roles/permissions)
- **Database:** SQLite (dev), configurable for MySQL/PostgreSQL
- **Frontend:** Blade templates + Tailwind CSS 4.0 + Alpine.js (via Filament)
- **Asset Bundling:** Vite
- **Image Processing:** Intervention/Image v3

## Project Structure
- `app/Filament/` - Admin panel resources, pages, and widgets
- `app/Http/Controllers/` - Public-facing route handlers
- `app/Models/` - Eloquent models (Visa, Course, Post, Country, Testimonial, SiteSetting, etc.)
- `resources/views/` - Blade templates for public site
- `database/migrations/` - All schema migrations
- `public/js/` - Frontend JavaScript libraries (jQuery, Bootstrap, etc.)
- `public/css/` - Frontend CSS files

## Key Features
- Dynamic CMS for countries, visas, courses, blog posts
- Filament admin panel at `/admin`
- Site-wide settings (theme, header/footer, social media, WhatsApp number, GA ID, Facebook Pixel)
- Contact form with subject field, DB persistence, rate limiting (5/min), admin badge for new submissions
- Newsletter subscription system with DB persistence (`newsletter_subscribers`), re-subscribe logic, rate limiting (3/min), CSV export, active-count badge in admin
- Site-wide search at `/search?q=...` — searches posts, countries, visas, courses
- Open Graph / Twitter Card SEO meta tags in layout
- WhatsApp floating button (reads from site settings, wa.me link)
- Back-to-top button
- Gen-Z trust badge strip on homepage (social proof)
- Inter font, modern card hover effects
- Google Analytics & Facebook Pixel integration via site settings
- User management resource in admin (with Spatie role assignment, password hashing)
- Admin dashboard shows: countries, visas, courses, blog posts, new enquiries, subscriber counts
- Role-based access: admin panel requires `admin` or `super_admin` Spatie role
- Media management with image compression
- Admin credentials: admin@jayalathholdings.com / password

## Development Setup
1. `composer install`
2. Copy `.env.example` to `.env` and set `APP_KEY` via `php artisan key:generate`
3. `touch database/database.sqlite`
4. `php artisan migrate`
5. `php artisan db:seed`
6. `php artisan storage:link`
7. `npm install && npm run build`
8. `php artisan serve --host=0.0.0.0 --port=5000`

## Workflow
- **Start application:** `php artisan serve --host=0.0.0.0 --port=5000` (port 5000, webview)

## Important Notes
- `AdminPanelProvider` wraps `SiteSetting::first()` in try/catch to avoid boot errors before migrations run
- `bootstrap/app.php` uses `trustProxies(at: '*')` so HTTPS asset URLs work correctly through the Replit proxy
- Assets are pre-built in `public/build/` for production
- Sessions and cache use the database driver
- Storage symlink: `public/storage` → `storage/app/public`

## Bug Fixes Applied (QA Pass)
- **JS form files** (`public/js/hero-request-form.js`, `contact-form.js`, `request-form.js`, `hero-register-form.js`): Replaced broken AJAX calls to non-existent `php/*.php` files with proper client-side validation + native form submission to Laravel routes
- **ContactRequest**: Made `message` field `nullable` so hero forms (which have no message textarea) can submit successfully
- **ContactController**: Added default message `'Request for free consultation'` when no message is provided (prevents DB NOT NULL violation)
- **Layout CSRF token**: Moved `<meta name="csrf-token">` from `<body>` to `<head>` where it belongs
- **Flash messages**: Added session-based success/error/validation alert display to the main layout, visible on all pages after form submissions
