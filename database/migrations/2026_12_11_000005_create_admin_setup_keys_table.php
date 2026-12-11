<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_setup_keys', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->char('key_hash', 64)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_setup_keys');
    }
};
