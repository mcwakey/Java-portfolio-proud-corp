Build a complete dynamic portfolio website with an admin dashboard for an African artist named Java Cristal Gaga.

The website should be built with Laravel, MySQL/MariaDB, Blade templates, Tailwind CSS, and Alpine.js where needed.

The public website must include the following pages:

1. Home page
- Hero section with artist name: Java Cristal Gaga
- Short intro: Cameroonian singer, actress, and performer known for LAGAGAMIZIK
- Featured song/video
- CTA buttons: Listen Now, Book Artist, Contact

2. About page
- Biography section
- Origin and career journey
- Artistic style: afrobeat, rumba, soukous, urban music
- Visual identity: Gaga Africa and LAGAGAMIZIK

3. Music page
- List songs and albums
- Fields: title, year, cover image, description, YouTube link, Spotify link, Apple Music link, Shazam link
- Ability to mark one song as featured

4. Videos page
- YouTube embedded videos
- Fields: title, description, YouTube URL, category

5. Gallery page
- Image gallery with categories
- Fields: image, caption, category

6. News page
- Blog/news articles
- Fields: title, slug, featured image, content, status, published date

7. Filmography page
- List movies and productions
- Example titles: Vilaine fille mauvais garçon, Le Parrain, The Last Don, L'Étranger, La fille la mère le menteur
- Fields: title, year, role, description, poster image

8. Events page
- Upcoming and past events
- Fields: title, date, location, description, ticket link, status

9. Contact page
- Contact form
- Booking email
- WhatsApp link
- Social media links

Create an admin dashboard with authentication.

Admin dashboard modules:
- Dashboard overview with counts for songs, videos, gallery images, news, events, and unread messages
- Manage artist profile
- Manage music
- Manage videos
- Manage gallery
- Manage news
- Manage filmography
- Manage events
- Manage contact messages
- Manage website settings

Create Laravel migrations, models, controllers, routes, form requests, validation, file upload handling, and Blade views.

Models needed:
- ArtistProfile
- Song
- Video
- GalleryImage
- NewsPost
- Filmography
- Event
- ContactMessage
- WebsiteSetting

Use soft deletes where useful.
Use slugs for news posts.
Use storage:link for public uploaded files.
Use pagination on admin listing pages.
Add search filters in admin tables.
Add status fields where needed: published, draft, active, inactive.
Make the frontend responsive and modern.
Use a bold, colorful, artistic design suitable for a musician and performer.
Use Tailwind CSS.
Add dark sidebar admin layout.
Make the admin dashboard clean, modern, and mobile responsive.

Seed initial data using the following content:
- Artist name: Java Cristal Gaga
- Artistic identity: LAGAGAMIZIK
- Style: afrobeat, rumba, soukous, urban music
- Songs/projects:
  2017 Oh Mama feat Docteur Micky
  2018 C’est pas gratuit
  2018 Le Chéquier
  2019 C’est ça la meuf
  2021 Suffer
  2023 Toi et Moi
  2023 One Love / Peace and Love
  2024 Incha’Allah
  2025 Sans Toi
  2025 Joyeux Anniversaire
  2026 Laissez Les Parler
- Filmography:
  Vilaine fille mauvais garçon
  Le Parrain
  The Last Don
  L'Étranger
  La fille la mère le menteur

Also create a README.md explaining installation:
composer install
npm install
cp .env.example .env
php artisan key:generate
configure database
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve


Database modules we should create
artist_profiles
songs
videos
gallery_images
news_posts
filmographies
events
contact_messages
website_settings
users