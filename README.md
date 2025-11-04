# MovieBase - Laravel Movie Management System 🎬

Test project for Backend Developer position (PHP, Laravel).

## 📋 About

A simple movie catalog with admin panel and multilingual support. Built with Laravel 12 and Bootstrap 5.

## 🚀 Features

### Admin Panel
- **Movies CRUD** - Create, edit, delete movies with posters, screenshots, trailers
- **People CRUD** - Manage directors, actors, screenwriters, composers
- **Tags CRUD** - Simple tag management
- **Multilingual** - Ukrainian and English
- **File uploads** - Posters, photos, screenshots
- **Date-based trailer visibility** - Show trailers only within specified dates

### Client Side
- **Movie catalog** - Paginated movie list
- **Movie details page** - Full movie information with cast
- **Language switcher** - Preserves current page
- **Localized URLs** - `/uk/movies`, `/en/movies`
- **Responsive design** - Bootstrap 5

## 🛠 Tech Stack

- **Laravel 12** (PHP 8.2+)
- **MySQL** / MariaDB
- **Bootstrap 5**
- **Laravel Breeze** - Authentication
- **mcamara/laravel-localization** - Multilingual support

## 📦 Installation

### Requirements
- PHP >= 8.2
- Composer
- MySQL
- Node.js & npm

### Steps

1. **Clone repository**
```bash
git clone <your-repo-url>
cd movie-base
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database** in `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moviebase
DB_USERNAME=root
DB_PASSWORD=
```

5. **Create database**
```bash
mysql -u root -e "CREATE DATABASE moviebase CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Create storage link**
```bash
php artisan storage:link
```

8. **Build assets**
```bash
npm run build
```

9. **Start server**
```bash
php artisan serve
```

10. **Visit application**
```
http://127.0.0.1:8000
```

## 👤 Access

1. Register new account: `/register`
2. Login: `/login`
3. Access admin panel: `/admin/movies`

## 📁 Project Structure
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   ├── HomeController  # Client home page
│   │   └── MovieController # Movie details page
│   └── Requests/           # Form validation
├── Models/
│   ├── Movie
│   ├── Person
│   ├── Tag
│   └── MovieScreenshot
database/
└── migrations/
resources/
├── views/
│   ├── components/
│   │   ├── layout.blade.php       # Client layout
│   │   └── admin-layout.blade.php # Admin layout
│   ├── admin/                     # Admin views
│   └── movies/                    # Client views
└── lang/
    ├── uk.json
    └── en.json
routes/
└── web.php
```

## 🌍 Localization

Supported languages:
- 🇺🇦 Ukrainian (default)
- 🇬🇧 English

URLs:
- `/uk/movies` - Ukrainian
- `/en/movies` - English

## 🔒 Business Logic

- Movies with status **Hide** return 404
- Trailers visible only within specified date range
- Multilingual content (titles, descriptions, names)
- Many-to-many relationships (movies ↔ people, movies ↔ tags)

## 📸 Screenshots

Admin panel includes:
- Movie management with poster upload
- People management with photo upload
- Tag management
- Pagination for all lists

Client side includes:
- Movie grid with posters
- Movie details with cast, tags, trailer
- Language switcher

## ⚙️ Configuration

### Supported Locales
Edit `config/laravellocalization.php`:
```php
'supportedLocales' => [
    'uk' => ['name' => 'Ukrainian', 'native' => 'Українська'],
    'en' => ['name' => 'English', 'native' => 'English'],
],
```

### Hide Default Locale in URL
```php
'hideDefaultLocaleInURL' => false,
```

## 🧪 Testing
```bash
php artisan test
```
