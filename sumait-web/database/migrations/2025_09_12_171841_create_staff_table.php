<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $t) {
            $t->id();
            $t->string('first_name');
            $t->string('last_name');
            $t->string('slug')->unique();
            $t->string('title')->nullable();     // Dr., Prof., Mr., Ms.
            $t->string('position')->nullable();  // Lecturer, Dean, etc.
            $t->foreignId('faculty_id')->nullable()->constrained();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('scholar_url')->nullable();
            $t->string('orcid')->nullable();
            $t->string('scopus_id')->nullable();
            $t->text('bio')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
