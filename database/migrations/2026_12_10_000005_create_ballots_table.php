<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ballots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('election_id');
            $table->unsignedBigInteger('candidate_id');

            $table->foreign(['election_id', 'candidate_id'])
                ->references(['election_id', 'id'])
                ->on('candidates')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ballots');
    }
};
