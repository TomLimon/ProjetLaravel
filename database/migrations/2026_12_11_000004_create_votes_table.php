<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $sqlite = DB::connection()->getDriverName() === 'sqlite';

        Schema::create('votes', function (Blueprint $table) use ($sqlite) {
            $table->id();
            if ($sqlite) {
                $table->rawColumn('score', 'integer check (score in (1, 2, 3, 4, 5))');
            } else {
                $table->unsignedTinyInteger('score');
            }
            $table->text('comment')->nullable();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'submission_id']);
        });

        if (! $sqlite) {
            DB::statement('alter table votes add constraint votes_score_range check (score in (1, 2, 3, 4, 5))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
