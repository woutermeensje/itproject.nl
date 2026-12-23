# ITproject.nl (voorheen Cablemanagement.nl)

Laravel-versie van de WordPress-site cablemanagement.nl. Zelfde URLs (met slash aan het eind).

```sh
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
php artisan db:seed     # zet alle pagina's uit database/data/pages.json in de database (mag vaker)
php artisan serve --port=8125
```

Menu, footer en contactgegevens: `config/site.php`. Afbeeldingen staan in `public/images`. De WordPress-site is offline, dus `wp:import` werkt niet meer.

Bij elke deploy: `php artisan migrate --force && php artisan db:seed --force`
