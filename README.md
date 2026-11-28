# Nizam Portfolio (Laravel)

Personal portfolio website built with Laravel 12, Inertia.js, and React. It is the Laravel version of [Portofolio-Next](https://github.com/Nizzami/Portofolio-Next): the pages, animations, and design are the same, while Laravel handles routing, project data, SEO meta tags, the sitemap, and the Spotify API.

## Features

- **Fullpage scrolling** on the home page with a sidebar indicator
- **Framer Motion animations** on every page
- **Project data from JSON** (`resources/data/projects.json`) with category filtering, detail pages, and an archive
- **Server-rendered SEO meta**: title, description, OpenGraph, canonical URL, and JSON-LD are rendered by Blade, so crawlers see them without running JavaScript
- **Spotify "now playing" widget**: credentials stay on the server, responses are cached
- **Dynamic sitemap** at `/sitemap.xml`
- **Security headers** on every response
- **Custom 404 page**
- No database required

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** React 19 via Inertia.js 2, Vite 7
- **Styling:** Tailwind CSS 4
- **Animations:** Framer Motion
- **Scrolling:** `@nizam/react-fullpage-snap` (local package in `packages/`)

## Getting Started

### Requirements

- PHP 8.2 or newer (Laragon works)
- Composer
- Node.js 20 or newer

### Installation

```bash
git clone https://github.com/Nizzami/Portofolio-Laravel.git
cd Portofolio-Laravel
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Development

Run these in two terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

Then open http://localhost:8000.

### Tests

```bash
php artisan test
```

## Environment Variables

| Variable | Purpose |
|---|---|
| `APP_URL` | Public URL, used for canonical links, OpenGraph, and the sitemap |
| `SPOTIFY_CLIENT_ID`, `SPOTIFY_CLIENT_SECRET`, `SPOTIFY_REFRESH_TOKEN` | Spotify widget. Server-only; leave empty to show "Currently offline" |
| `VITE_INTELLITICKS_CLIENT_ID` | Intelliticks chat widget. Leave empty to disable it |

For Spotify API setup, see [leerob.io/blog/spotify-api-nextjs](https://leerob.io/blog/spotify-api-nextjs) (the token steps are the same).

## Editing Content

- **Projects:** `resources/data/projects.json`
- **Site name, email, SEO keywords, social links:** `config/site.php`
- **Pages and components:** `resources/js/Pages` and `resources/js/Components`
- **Images and CV:** `public/image` and `public/docs/cv.pdf`

## Deployment

Laravel needs a PHP host (shared hosting with cPanel, a VPS, or Laravel Cloud). Vercel does not run PHP.

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://nizam.my.id` in `.env` on the server, and point the web root to the `public/` folder.

## Project Structure

```
app/
├── Http/Controllers/   # Page, Project, Spotify, and Sitemap controllers
├── Http/Middleware/    # Inertia and security headers
└── Support/            # ProjectRepository (JSON data) and Seo (meta tags)
config/site.php         # Site-wide settings
resources/
├── data/projects.json  # Project data
├── js/
│   ├── app.jsx         # Inertia entry point
│   ├── Layouts/        # Navbar, footer, and fullpage layouts
│   ├── Pages/          # Home, About, Projects, NotFound
│   └── Components/     # Shared React components
└── views/              # Blade root template and sitemap
routes/web.php          # All routes
```

## Credits

This site is based on [Alvalens-porto-2-nextJs](https://github.com/Alvalens/Alvalens-porto-2-nextJs) by Alvalen Shafelbilyunazra, released under GPL-3.0, and ported to Laravel.

## License

This project is licensed under the GPL-3.0 License. See the [LICENSE](LICENSE) file for details.

Copyright (C) 2025 Alvalen Shafelbilyunazra (original work)
Copyright (C) 2025 Nizzami Ramdhan (modifications)
