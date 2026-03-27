---
name: immiex
description: Help with ImmiEx Laravel immigration website development - models, routes, Filament resources, and patterns.
trigger: User asks about ImmiEx project, immigration website features, or needs help with project-specific patterns.
user_invocable: true
---

# ImmiEx Laravel Project Skill

Help with development tasks for the ImmiEx Immigration and Visa Consulting Laravel website.

## Project Overview

ImmiEx is a Laravel 12 immigration and visa consulting website with a Filament 3 CMS admin panel.

**Tech Stack**: Laravel 12, PHP 8.2+, Filament 3, Blade Templates, Bootstrap/jQuery

## Key Directories

```
app/
├── Http/Controllers/     # Frontend controllers
├── Models/               # Eloquent models
├── Filament/Resources/   # Admin CRUD resources
├── Policies/             # Authorization policies
database/migrations/      # Database schema
resources/views/          # Blade templates
routes/web.php           # Frontend routes
```

## Core Models

| Model | Purpose | Key Fields |
|-------|---------|------------|
| `SiteSetting` | Site configuration | site_name, theme_color, meta_* |
| `HeroSection` | Homepage hero | title, subtitle, image |
| `Service` | Immigration services | icon, title, description, link |
| `Country` | Countries | name, slug, flag_image, description |
| `Visa` | Visa types | title, slug, country_id, requirements, fee |
| `Course` | Educational courses | title, slug, description, price |
| `Post` | Blog posts | title, slug, category_id, content |
| `Testimonial` | Client reviews | name, content, rating |
| `Partner` | Partner companies | name, logo, country |
| `Faq` | FAQs | question, answer, faq_category_id |
| `MenuItem` | Navigation | label, url, parent_id |
| `ContactSubmission` | Form submissions | name, email, message |

## Standard Model Patterns

All content models follow these conventions:

```php
// Fillable fields
'slug', 'is_active', 'sort_order'

// Common scopes
public function scopeActive($query) {
    return $query->where('is_active', true);
}

public function scopeOrdered($query) {
    return $query->orderBy('sort_order')->orderBy('id');
}

// Route binding by slug
public function getRouteKeyName(): string {
    return 'slug';
}
```

## Frontend Routes

| Route | Controller | Purpose |
|-------|------------|---------|
| `/` | HomeController | Homepage |
| `/about` | AboutController | About page |
| `/services` | ServiceController | Services listing |
| `/countries` | CountryController | Countries listing |
| `/countries/{slug}` | CountryController@show | Country details |
| `/visas` | VisaController | Visas listing |
| `/visas/{slug}` | VisaController@show | Visa details |
| `/courses` | CourseController | Courses listing |
| `/courses/{slug}` | CourseController@show | Course details |
| `/blog` | BlogController | Blog listing |
| `/blog/{slug}` | BlogController@show | Blog post |
| `/contact` | ContactController | Contact form |
| `/faqs` | FaqController | FAQs page |

## Admin Panel

Access at `/admin` with Filament CMS.

**Navigation Groups**:
- **Homepage**: HeroSection, Service, Testimonial, Partner, TeamMember, Statistic, CtaSection
- **Countries & Visas**: Country, Visa
- **Education**: Course
- **Blog**: Category, Post, Tag
- **FAQs**: FaqCategory, Faq
- **Settings**: MenuItem, FooterLink, ContactSubmission

## Creating New Resources

### 1. Create Migration
```bash
php artisan make:migration create_resources_table
```

Fields: `id`, `title`, `slug`, `is_active` (boolean, default true), `sort_order` (integer, default 0), `timestamps`

### 2. Create Model
```bash
php artisan make:model Resource
```

Include: `scopeActive()`, `scopeOrdered()`, `getRouteKeyName()` returning 'slug'

### 3. Create Filament Resource
```bash
php artisan make:filament-resource Resource
```

### 4. Create Policy
```bash
php artisan make:policy ResourcePolicy --model=Resource
```

### 5. Register Shield Permissions
```bash
php artisan shield:generate --resource=ResourceResource
```

## Common Commands

```bash
# Development server
php artisan serve

# Run migrations
php artisan migrate

# Fresh migrations with seeders
php artisan migrate:fresh --seed

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Generate permissions
php artisan shield:generate --all

# Install dependencies
composer install
npm install && npm run build
```

## Code Style Guidelines

- Use PSR-12 coding standards
- Models use `$fillable` arrays, not `$guarded`
- Cast dates and booleans in `$casts`
- Use route model binding with slugs
- Foreign keys should use `constrained()` and `nullOnDelete()`
- Add indexes on `is_active`, `sort_order`, and foreign keys

## Views Structure

```
resources/views/
├── layouts/app.blade.php    # Main layout
├── partials/
│   ├── header.blade.php     # Navigation header
│   └── footer.blade.php     # Site footer
├── home.blade.php           # Homepage
├── about.blade.php          # About page
├── services.blade.php       # Services listing
├── countries.blade.php      # Countries listing
├── country-details.blade.php
├── visas.blade.php          # Visas listing
├── visa-details.blade.php
├── courses.blade.php        # Courses listing
├── course-details.blade.php
├── blog.blade.php           # Blog listing
├── post.blade.php           # Blog post
├── contact.blade.php        # Contact form
├── faqs.blade.php           # FAQs
└── partners.blade.php       # Partners
```

## Site Settings Access

```php
// In controller
$settings = \App\Models\SiteSetting::first();

// In view (via SiteSetting::current())
$settings = \App\Models\SiteSetting::current();
```

Available settings: `site_name`, `logo`, `favicon`, `theme_color`, `meta_description`, `meta_keywords`, `google_analytics_id`, `custom_scripts`