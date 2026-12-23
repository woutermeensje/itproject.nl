<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Zet alle pagina's uit database/data/pages.json in de database.
 * De WordPress-site is offline, dus dit bestand is de bron van de teksten.
 * Mag bij elke deploy draaien: bestaande pagina's worden bijgewerkt, contactberichten blijven staan.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (File::json(database_path('data/pages.json'), JSON_THROW_ON_ERROR) as $page) {
            Page::updateOrCreate(['wp_id' => $page['wp_id']], $page);
        }
    }
}
