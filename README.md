# Java Cristal Gaga Portfolio

A dynamic Laravel portfolio website and admin dashboard for Java Cristal Gaga, a Cameroonian singer, actress, and performer known for LAGAGAMIZIK.

## Stack

- Laravel 12
- MySQL or MariaDB
- Blade templates
- Tailwind CSS
- Alpine.js

## Features

- Public pages for home, about, music, videos, gallery, news, filmography, events, and contact.
- Admin authentication with a dark responsive dashboard.
- CRUD management for artist profile, music, videos, gallery images, news posts, filmography, events, contact messages, and website settings.
- Image uploads through Laravel's public storage disk.
- Search filters and pagination on admin listing pages.
- Seeded artist profile, songs/projects, filmography, starter news, event, video, settings, and admin account.

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure your MySQL or MariaDB database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=java_cristal_gaga
DB_USERNAME=root
DB_PASSWORD=
```

Run the database, storage, and asset setup:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

## Admin Login

Open `/admin/login` and use the seeded account:

```text
Email: admin@javacristalgaga.com
Password: password
```

Change the password immediately after deploying to a public environment.

## Content Modules

The application creates these database modules:

- `artist_profiles`
- `songs`
- `videos`
- `gallery_images`
- `news_posts`
- `filmographies`
- `events`
- `contact_messages`
- `website_settings`
- `users`

Uploaded files are stored on the `public` disk and served through the `/storage` symlink created by `php artisan storage:link`.