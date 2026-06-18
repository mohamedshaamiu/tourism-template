What cloning each new project looks like
Since .env is gitignored and caches are now untracked, a fresh clone is clean. Per new project (guesthouse, watersports):

git clone this repo → rename remote/folder.
composer install (regenerates bootstrap/cache/*), npm install.
Copy .env.example → .env, set its own APP_NAME, APP_URL, and a new DB_DATABASE; run php artisan key:generate.
Create that project's MySQL DB + import its data dump.
Add a vhost (same pattern we used here, DocumentRoot → …/public).
