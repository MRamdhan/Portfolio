<?php

namespace App\Providers;

use App\Storage\PortfolioDisk;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('portfolio-db', function ($app, array $config) {
            $adapter = new PortfolioDisk($config['bucket']);
            return new FilesystemAdapter(new Filesystem($adapter), $adapter, $config);
        });
        if (config('filesystems.disks.local.driver') === 'portfolio-db') {
            config(['livewire.temporary_file_upload.rules'=>'required|file|max:2048']);
        }
    }
}
