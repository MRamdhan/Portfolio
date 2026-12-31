<?php

namespace App\Console\Commands;

use Dotenv\Dotenv;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportPortfolio extends Command
{
    protected $signature = 'portfolio:import-local';
    protected $description = 'Salin konten dan upload XAMPP ke database cloud kosong';

    public function handle(): int
    {
        if (app()->environmentFile() !== '.env.cloud' || config('filesystems.disks.public.driver') !== 'portfolio-db') {
            $this->error('Gunakan --env=cloud dengan PORTFOLIO_DB_FILES=true.');
            return self::FAILURE;
        }
        $local = Dotenv::parse(file_get_contents(base_path('.env')));
        config(['database.connections.source' => [
            'driver'=>'mysql', 'host'=>'127.0.0.1', 'port'=>$local['DB_PORT'] ?? 3306,
            'database'=>$local['DB_DATABASE'], 'username'=>$local['DB_USERNAME'],
            'password'=>$local['DB_PASSWORD'] ?? '', 'charset'=>'utf8mb4',
        ]]);
        $source = DB::connection('source');
        $tables = ['profiles', 'projects', 'skills', 'experiences', 'social_links'];
        foreach ([...$tables,'portfolio_files'] as $table) {
            if (DB::table($table)->exists()) {
                $this->error("Tabel $table sudah berisi data. Impor dibatalkan.");
                return self::FAILURE;
            }
        }
        if (!$source->table('profiles')->exists()) {
            $this->error('Profil lokal tidak ditemukan.');
            return self::FAILURE;
        }
        $disk = Storage::build(['driver'=>'local', 'root'=>storage_path('app/public'), 'throw'=>true]);
        DB::transaction(function () use ($source, $tables, $disk) {
            foreach ($tables as $table) {
                $rows = $source->table($table)->orderBy('id')->get();
                foreach ($rows as $row) {
                    $path = $row->image ?? $row->cv ?? null;
                    if ($path) {
                        Storage::disk('public')->put($path, $disk->get($path));
                    }
                    $values = (array) $row;
                    unset($values['id']);
                    DB::table($table)->insert($values);
                }
                $this->line("$table: ".$rows->count());
            }
        });
        $this->info('Impor selesai. Buat akun admin cloud dengan portfolio:admin --env=cloud.');
        return self::SUCCESS;
    }
}
