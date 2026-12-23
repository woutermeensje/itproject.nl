<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * Zet de oude WordPress-afbeeldingen om naar WebP in public/images (volgens SEO.md):
 * - nieuwe, beschrijvende bestandsnaam uit config/seo.php ('images');
 * - foto's in twee breedtes (1200 en 640 pixels, voor srcset), logo's in één breedte (400);
 * - nooit groter dan het origineel, zonder EXIF-gegevens.
 *
 * Werkt met elke map waar de uploads in staan (submappen mogen), bijvoorbeeld een backup van wp-content/uploads.
 * Van elke afbeelding pakt het commando de grootste versie die het vindt.
 * Nodig: cwebp (brew install webp). Alleen lokaal: de WebP-bestanden gaan mee naar de server.
 */
class ConvertImages extends Command
{
    protected $signature = 'images:webp {source : Map met de oude afbeeldingen} {--force : Bestaande WebP-bestanden opnieuw maken}';

    protected $description = 'Zet WordPress-afbeeldingen om naar WebP met goede bestandsnamen';

    public function handle(): int
    {
        $source = rtrim($this->argument('source'), '/');
        if (! is_dir($source)) {
            $this->components->error("Map bestaat niet: {$source}");

            return self::FAILURE;
        }
        if (! Process::run('command -v cwebp')->successful()) {
            $this->components->error('cwebp ontbreekt. Installeer het met: brew install webp');

            return self::FAILURE;
        }

        $originals = $this->findOriginals($source);
        $done = [];
        $rows = [];

        foreach (config('seo.images') as $stem => $slug) {
            if (isset($done[$slug])) {
                continue;
            }
            if (! isset($originals[$stem])) {
                $rows[$slug] ??= [$slug, '-', 'niet gevonden'];

                continue;
            }

            [$file, $width] = $originals[$stem];
            $made = [];
            foreach ($this->widths($slug, $width) as $target) {
                $out = public_path("images/{$slug}-{$target}.webp");
                if (! is_file($out) || $this->option('force')) {
                    $quality = str_starts_with($slug, 'logo-') ? 90 : 80;
                    Process::run(['cwebp', '-quiet', '-q', (string) $quality, '-metadata', 'none', '-resize', (string) $target, '0', $file, '-o', $out])->throw();
                }
                $made[] = basename($out).' ('.round(filesize($out) / 1024).' KB)';
            }

            $done[$slug] = true;
            $rows[$slug] = [$slug, basename($file), implode(', ', $made)];
        }

        $this->table(['Naam', 'Bron', 'WebP'], array_values($rows));

        return self::SUCCESS;
    }

    /** Breedtes om te maken: nooit breder dan het origineel. */
    private function widths(string $slug, int $original): array
    {
        $wanted = str_starts_with($slug, 'logo-') ? [400] : [1200, 640];

        return array_values(array_unique(array_map(fn ($w) => min($w, $original), $wanted)));
    }

    /** Per oude bestandsnaam (zonder -1024x683 / -scaled) het grootste bestand dat er is. */
    private function findOriginals(string $dir): array
    {
        $found = [];
        foreach (File::allFiles($dir) as $file) {
            if (! preg_match('~\.(jpe?g|png|webp|gif)$~i', $file->getFilename())) {
                continue;
            }
            $stem = str_replace("\u{00AD}", '', rawurldecode(pathinfo($file->getFilename(), PATHINFO_FILENAME)));
            $stem = preg_replace('~-(\d+x\d+|scaled)$~', '', $stem);
            $width = (int) (@getimagesize($file->getPathname())[0] ?? 0);

            if ($width && $width > ($found[$stem][1] ?? 0)) {
                $found[$stem] = [$file->getPathname(), $width];
            }
        }

        return $found;
    }
}
