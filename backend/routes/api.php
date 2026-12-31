<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/portfolio', PortfolioController::class);

Route::get('/media/{path}', function (string $path) {
    abort_unless(config('filesystems.disks.public.driver') === 'portfolio-db', 404);
    $file = DB::table('portfolio_files')->where('bucket', 'public')->where('path', $path)->first();
    abort_unless($file, 404);
    $allowed = ['image/png', 'image/jpeg', 'image/webp', 'application/pdf'];
    if (str_starts_with($path, 'originals/')) {
        $allowed[] = 'image/svg+xml';
    }
    abort_unless(in_array($file->mime, $allowed, true), 404);
    return response(base64_decode($file->payload, true), 200, [
        'Content-Type'=>$file->mime,
        'X-Content-Type-Options'=>'nosniff',
        'Cache-Control'=>'public, max-age=3600, s-maxage=86400',
    ]);
})->where('path', '.*');
