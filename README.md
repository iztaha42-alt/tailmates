# Tailmates

A pet adoption marketplace built with Laravel 13, Blade and Tailwind CSS. School project.

- **Adopt:** browse animals by section (Dogs, Cats, Rabbits, Birds, Small pets, Reptiles), filter by size, sex, age and town, and send the lister an adoption request.
- **List a pet:** anyone with an account can list an animal with a photo, then approve or decline requests. Approving one marks the animal adopted and declines the other pending requests.
- **Vets:** vets sign up as a vet, publish a clinic profile with services and prices, and accept or decline appointment requests from pet owners.

Prices are only displayed. Payment happens offline, and there is no payment gateway.

## Running it (Docker + Laravel Sail)

PHP, Composer, MySQL and Node all run inside Docker through Laravel Sail. Run the commands inside the Ubuntu WSL distro (Sail does not run from PowerShell or Git Bash):

```bash
cd ~/school-php-project
sail up -d                     # start the app + MySQL containers
sail composer install          # PHP dependencies (first time)
sail npm install && sail npm run build   # front-end assets (first time, or after CSS/JS changes)
sail artisan storage:link      # first time: serve uploaded photos
sail artisan migrate:fresh --seed        # create tables + demo data
```

Then open http://localhost.

During development, `sail npm run dev` rebuilds CSS and JS automatically while you edit.

## Demo accounts

All demo accounts use the password `password`:

| Email | Role |
|---|---|
| adopter@tailmates.test | Adopter with one pending request |
| maya@tailmates.test | Lists animals (has a request to answer) |
| rescue@tailmates.test | Shelter account |
| lena@tailmates.test | Vet at Riverside Veterinary Clinic |

All people, animals and clinics are invented. When the machine is online, the seeder downloads animal photos from Wikimedia Commons (freely licensed). Each listing links to its photo's source page. Without a connection, listings show a "No photo yet" block instead.

## Where things are

| What | Where |
|---|---|
| Routes | `routes/web.php` |
| Controllers | `app/Http/Controllers` (animals, adoption requests, vets, appointments, dashboard, auth) |
| Models | `app/Models` (User, Category, Animal, AdoptionRequest, VetProfile, VetService, Appointment) |
| Database tables | `database/migrations` |
| Demo data | `database/seeders/DatabaseSeeder.php` |
| Pages | `resources/views` (layout and reusable parts in `components/`) |
| Colours, fonts, buttons | `resources/css/app.css` |
| Currency symbol | `config/tailmates.php` (or `TAILMATES_CURRENCY` in `.env`) |

## Live site (Vercel)

Live at **https://tailmates-two.vercel.app**. The setup:

- PHP runs on Vercel through the community runtime `vercel-php` (`vercel.json`, entry point `api/index.php`).
- The database is **Neon Postgres**, added through the Vercel Marketplace. Its connection string reaches the app as `DATABASE_URL`. Vercel's PHP runtime can't send the endpoint ID the way newer Postgres clients do, so `app/Database/NeonPostgresConnector.php` adds Neon's `endpoint` option itself.
- Photos go to **Vercel Blob** (`PHOTO_STORAGE=blob`, see `app/Support/Photos.php`), because Vercel's file system is read-only.
- Sessions are kept in cookies, the cache is in memory, and logs go to stderr. The full list of settings is in `vercel.json`.

### Deploy a new version

The GitHub repo (https://github.com/iztaha42-alt/tailmates) is connected to Vercel, so **every push to `main` redeploys the live site**. Pushes to other branches get their own preview URL.

```bash
git add -A && git commit -m "Describe the change" && git push
```

To deploy without pushing, run the Vercel CLI from Windows PowerShell. `public/storage` is a symlink that the CLI can't read through the WSL share, so move it aside during the upload:

```powershell
wsl -d Ubuntu -- bash -c "cd ~/school-php-project && rm public/storage"
cd \\wsl$\Ubuntu\home\taha\school-php-project
vercel deploy --prod
wsl -d Ubuntu -- bash -c "cd ~/school-php-project && ln -sfn /var/www/html/storage/app/public public/storage"
```

### Change the production database

The production secrets are kept outside the project, in `~/tm-scripts/vercel-prod.env`. To refresh them, run `vercel env pull` with that path as the file argument. Don't leave a `.env.local` in the project folder: it breaks the local site with a "No application encryption key" error. `vercel link` and `vercel env pull` create that file by default, so delete it if it appears.

To run an artisan command against Neon from the Sail container, override the database settings for that one run. Set `DB_PORT=5432` too, because the Neon URL has no port and the local `.env` says 3306:

```bash
docker exec -u sail -e DB_CONNECTION=pgsql -e DB_PORT=5432 -e DB_URL="<DATABASE_URL_UNPOOLED>" \
  -e PHOTO_STORAGE=blob -e BLOB_READ_WRITE_TOKEN="<token>" \
  school-php-project-laravel.test-1 php artisan migrate --force
```
