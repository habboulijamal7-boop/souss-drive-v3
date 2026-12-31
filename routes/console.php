<?php
use App\Models\Car;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

// Downloads the main photo of each car's Wikipedia article (free licences only)
Artisan::command('cars:images', function () {
    $titles = [
        'bmw-serie-3' => 'BMW 3 Series (G20)', 'mercedes-classe-c' => 'Mercedes-Benz C-Class (W206)',
        'dacia-logan' => 'Dacia Logan', 'renault-clio-5' => 'Renault Clio',
        'vw-golf-8' => 'Volkswagen Golf Mk8', 'range-rover-evoque' => 'Range Rover Evoque',
        'audi-a6' => 'Audi A6', 'hyundai-tucson' => 'Hyundai Tucson',
        'bmw-m4' => 'BMW M4', 'amg-c63' => 'Mercedes-Benz C-Class (W205)', 'range-rover-sport' => 'Range Rover Sport',
        'porsche-911' => 'Porsche 911', 'audi-rs7' => 'Audi RS7',
    ];
    $web = fn () => Http::withUserAgent('SoussDrive/1.0 (student project)')->timeout(30)->retry(3, 3000);
    $dir = public_path('img/cars'); @mkdir($dir, 0755, true);
    foreach (Car::all() as $car) {
        $file = "$dir/{$car->slug}.jpg";
        if (file_exists($file)) { $this->line("Already there: {$car->name}"); continue; }
        try {
            $json = $web()->get('https://en.wikipedia.org/w/api.php', [
                'action' => 'query', 'format' => 'json', 'formatversion' => 2, 'redirects' => 1,
                'titles' => $titles[$car->slug] ?? $car->name,
                'prop' => 'pageimages', 'piprop' => 'thumbnail|name', 'pithumbsize' => 1280, 'pilicense' => 'free',
            ])->json();
            $page = $json['query']['pages'][0] ?? [];
            if (empty($page['thumbnail'])) {
                $this->warn("No photo: {$car->name} ".($json['error']['info'] ?? ''));
                continue;
            }
            file_put_contents($file, $web()->get($page['thumbnail']['source'])->body());
            file_put_contents(public_path('img/credits.txt'),
                $car->name.' | https://commons.wikimedia.org/wiki/File:'.rawurlencode($page['pageimage'])."\n", FILE_APPEND);
            $this->info("OK: {$car->name}");
        } catch (\Throwable $e) { $this->error("{$car->name}: {$e->getMessage()}"); }
        sleep(2);
    }
});
