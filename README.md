# Chow — Recipe Blog & Shop

> **Course project:** I built this in 2025 as a course project while learning web development. It is for learning and reference only. Do not use it in production.

**Live demo:** [chow-recipe-blog.onrender.com](https://chow-recipe-blog.onrender.com)

Deployed on Render as a single Docker container running Apache, PHP and MariaDB. The database is seeded from `blog.sql` on first boot, and free instances have ephemeral storage, so data resets on each deploy or restart. Demo admin login: `admin@example.com` / `123456` at `/admin/`.

Chow is a recipe-sharing blog and small shop built with PHP and MySQL. It was one of my early course projects (2025). Users can read recipes, leave comments, submit their own recipes, and browse products. Admins manage recipes, products, comments, newsletter subscribers, and post visibility from a dashboard.

## Features

- Recipe listings, single recipe page, and search
- Product shop and single product pages
- User registration and login
- Recipe submission by users
- Comments
- Newsletter signup
- Admin dashboard: recipes/posts, products, comments, newsletter subscribers, audience control (public/private), add/edit/delete

## Tech stack

- PHP (`mysqli`)
- MySQL
- HTML, CSS, JavaScript, jQuery
- Font Awesome and a Bootstrap-based admin layout

## Project structure

- `blog/` — the main site
  - `index.php`, `recipes.php`, `recipe.php`, `shop.php`, `product.php`, `submit-recipe.php`, `login.php`, `comments.php`
  - `admin/` — admin dashboard
  - `includes/db.php` — database connection
- `blog.sql` — sample database with demo content
- `fresh.sql` — empty database schema

## Database

Database name: `blog`

Tables: `admin`, `comments`, `news` (newsletter subscribers), `post` (recipes), `products`.

## Setup

1. Copy the `blog/` folder into `htdocs` (XAMPP) or `public_html`.
2. Create a MySQL database named `blog`.
3. Import `fresh.sql` for an empty site, or `blog.sql` for sample content.
4. Set `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` in the environment, or edit `blog/includes/db.php`. The defaults are `localhost`, `root`, an empty password and `blog`.
5. Open the site in your browser. The admin dashboard is at `/admin/`.

Demo admin login (from the SQL files): `admin@example.com` / `123456`

## Running on Render

This repo includes a `Dockerfile` and `render.yaml` so it runs as one Render web service:

- The container runs Apache with PHP and a local MariaDB server (database `blog`).
- On first boot the entrypoint creates the database and app user from `DB_NAME`, `DB_USER` and `DB_PASSWORD`, then imports the SQL dump.
- Free Render web services have an ephemeral disk, so database changes reset whenever the service deploys or restarts.

Settings: runtime Docker, plan Free, region Frankfurt, health check path `/`.

## Notes

- This is a course project from 2025. It is a learning build, not a production app (the live demo runs on Render with an ephemeral database).
- Passwords are stored in plain text in this version.
- The SQL files use demo data. The sample data was cleaned before publishing.
