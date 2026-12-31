<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CloudStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_survives_new_disk_instances_and_temporary_files_are_private(): void
    {
        foreach (['local'=>'private', 'public'=>'public'] as $disk=>$bucket) {
            config(["filesystems.disks.$disk"=>['driver'=>'portfolio-db','bucket'=>$bucket,'throw'=>true]]);
        }
        $this->seed();
        $this->assertDatabaseCount('portfolio_files', 27);
        $image = file_get_contents(base_path('../public/asset/ui.png'));
        Storage::disk('local')->put('livewire-tmp/photo.png', $image);
        Storage::forgetDisk(['local', 'public']);
        $temp = Storage::disk('local');
        $this->assertEquals(['livewire-tmp/photo.png'], $temp->files('livewire-tmp'));
        $this->get('/api/media/livewire-tmp/photo.png')->assertNotFound();
        Storage::disk('public')->put('projects/photo.png', $temp->readStream('livewire-tmp/photo.png'));
        $temp->delete('livewire-tmp/photo.png');
        $this->get('/api/media/projects/photo.png')->assertOk()->assertHeader('Content-Type', 'image/png')
            ->assertContent($image);
        $feed = $this->getJson('/api/portfolio')->assertOk()->json();
        $this->get($feed['profile']['cv'])->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get($feed['skills'][2][1])->assertOk()->assertHeader('Content-Type', 'image/svg+xml');
    }
}
