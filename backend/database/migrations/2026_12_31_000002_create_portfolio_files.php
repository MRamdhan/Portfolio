<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_files', function (Blueprint $table) {
            $table->string('bucket', 12);
            $path = $table->string('path', 512);
            if (Schema::getConnection()->getDriverName() === 'mysql') {
                $path->collation('utf8mb4_bin');
            }
            $table->primary(['bucket', 'path']);
            $table->string('mime');
            $table->unsignedInteger('bytes');
            $table->unsignedBigInteger('modified');
            $table->mediumText('payload');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_files');
    }
};
