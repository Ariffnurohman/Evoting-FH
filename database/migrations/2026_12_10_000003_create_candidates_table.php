<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('candidate_number');
            $table->string('name');
            $table->string('chairman_name')->nullable();
            $table->string('vice_chairman_name')->nullable();
            $table->string('photo')->nullable();
            $table->text('vision');
            $table->text('mission');
            $table->enum('status', ['pending', 'verified'])->default('pending');
            $table->timestamps();

            $table->unique(['election_id', 'candidate_number']);
            $table->unique(['election_id', 'id']); // target foreign key komposit
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
