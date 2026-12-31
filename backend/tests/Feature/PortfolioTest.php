<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageProjects;
use App\Filament\Resources\Pages\ManageSkills;
use App\Models\{Project, Skill, User};
use Filament\Actions\{CreateAction, DeleteAction, EditAction};
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_admin_pages_are_private(): void
    {
        $this->get('/admin/projects')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/projects')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['', '/projects', '/skills', '/profiles', '/experiences', '/social-links'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_admin_creation_and_editing_existing_svg_skill(): void
    {
        $this->artisan('portfolio:admin')
            ->expectsQuestion('Email admin', 'admin@example.test')
            ->expectsQuestion('Password (minimal 12 karakter)', 'test-only-password')
            ->assertSuccessful();
        $this->actingAs(User::whereEmail('admin@example.test')->firstOrFail());
        $skill = Skill::whereTitle('Laravel')->firstOrFail();
        Livewire::test(ManageSkills::class)
            ->callAction(TestAction::make(EditAction::class)->table($skill), ['level'=>'Intermediate'])
            ->assertHasNoActionErrors();
        $this->assertSame('Intermediate', $skill->refresh()->level);
        $this->assertSame('originals/laravel.svg', $skill->image);
    }

    public function test_public_feed_respects_order_and_hidden_content(): void
    {
        Project::where('title', 'Mobil Bersih')->update(['published'=>false]);
        Project::where('title', 'EduQuest')->update(['position'=>0]);
        $this->getJson('/api/portfolio')->assertOk()->assertJsonPath('projects.0.title','EduQuest')
            ->assertJsonMissing(['title'=>'Mobil Bersih'])->assertJsonCount(12, 'skills');
        $this->postJson('/api/portfolio')->assertMethodNotAllowed();
    }

    public function test_project_lifecycle(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(ManageProjects::class)->callAction(CreateAction::class, [
            'title'=>'New portfolio', 'description'=>'Example', 'tags'=>['React'],
            'image'=>UploadedFile::fake()->createWithContent('image.png', file_get_contents(base_path('../public/asset/ui.png'))),
            'position'=>1, 'published'=>false,
        ])->assertHasNoActionErrors();
        $project = Project::whereTitle('New portfolio')->firstOrFail();
        Storage::disk('public')->assertExists($project->image);
        $this->getJson('/api/portfolio')->assertJsonMissing(['title'=>$project->title]);
        Livewire::test(ManageProjects::class)
            ->callAction(TestAction::make(EditAction::class)->table($project), ['published'=>true])
            ->assertHasNoActionErrors();
        $this->getJson('/api/portfolio')->assertJsonFragment(['title'=>$project->title]);
        Livewire::test(ManageProjects::class)->callAction(TestAction::make(DeleteAction::class)->table($project));
        $this->assertModelMissing($project);
    }
}
