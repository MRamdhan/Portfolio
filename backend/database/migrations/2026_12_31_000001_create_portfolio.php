<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            foreach (['first_name', 'last_name', 'role', 'country', 'phone', 'email', 'cv'] as $field) {
                $table->string($field);
            }
            $table->timestamps();
        });
        foreach (['projects', 'skills', 'experiences', 'social_links'] as $type) {
            Schema::create($type, function (Blueprint $table) use ($type) {
                $table->id();
                $table->string('title')->unique();
                $table->unsignedInteger('position')->default(0);
                $table->boolean('published')->default(false);
                if ($type !== 'social_links') {
                    $table->string('image');
                }
                if (in_array($type, ['projects', 'experiences'])) {
                    $table->text('description');
                }
                if ($type === 'projects') {
                    $table->json('tags');
                    $table->text('url')->nullable();
                    $table->text('demo')->nullable();
                }
                if ($type === 'skills') {
                    $table->string('level');
                }
                if ($type === 'social_links') {
                    $table->text('url');
                }
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['projects', 'skills', 'experiences', 'social_links', 'profiles'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
