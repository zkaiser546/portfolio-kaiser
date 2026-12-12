<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('portfolio:export', function () {
    $this->info('Exporting static site to public/ ...');

    // 1. Content JSON — served as a static file at /api/portfolio on Cloudflare Pages.
    $apiDir = public_path('api');
    if (! is_dir($apiDir)) {
        mkdir($apiDir, 0775, true);
    }
    file_put_contents(
        $apiDir.'/portfolio',
        json_encode(config('portfolio'), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );

    // 2. Shell HTML — renders the Blade view once with the final APP_URL baked in.
    $html = view('app')->render();

    // The SPA reads its content URL from the DOM; keep it relative so the
    // build works on any domain (pages.dev, previews, a future custom domain).
    $html = preg_replace('/data-portfolio-url="[^"]*"/', 'data-portfolio-url="/api/portfolio"', $html);

    file_put_contents(public_path('index.html'), $html);
    file_put_contents(public_path('404.html'), $html); // hash-routed SPA fallback

    $this->info('Wrote public/index.html, public/404.html and public/api/portfolio');
})->purpose('Export the portfolio as static files for Cloudflare Pages');
