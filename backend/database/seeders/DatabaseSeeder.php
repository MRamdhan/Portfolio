<?php

namespace Database\Seeders;

use App\Models\{Experience, Profile, Project, Skill, SocialLink};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Profile::exists()) {
            return;
        }
        $read = fn ($name) => json_decode(file_get_contents(base_path("../src/$name.json")), true, flags: JSON_THROW_ON_ERROR);
        $data = $read('portfolio');
        DB::transaction(function () use ($data, $read) {
            $profile = $data['profile'];
            $profile['cv'] = $this->copyAsset($profile['cv']);
            Profile::create($profile);
            foreach ([Project::class => $read('projects'), Experience::class => $data['experiences']] as $model => $rows) {
                foreach ($rows as $i => $row) {
                    $row['image'] = $this->copyAsset($row['image']);
                    $model::create($row + ['position' => $i+1, 'published' => true]);
                }
            }
            foreach ($data['skills'] as $i => $skill) {
                Skill::create(['title' => $skill[0], 'image' => $this->copyAsset($skill[1]), 'level' => $skill[2] ?? 'Expert',
                    'position' => $i+1, 'published' => true]);
            }
            foreach ($data['socials'] as $i => [$title, $url]) {
                SocialLink::create(compact('title', 'url') + ['position' => $i+1, 'published' => true]);
            }
        });
    }

    private function copyAsset(string $path): string
    {
        $target = 'originals/'.basename($path);
        if (!Storage::disk('public')->put($target, file_get_contents(base_path("../public/$path")))) {
            throw new \RuntimeException("Cannot import $path");
        }
        return $target;
    }
}
