<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grandmasters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country');
            $table->date('birth_date');
            $table->integer('max_rating');
            $table->string('tournament');
            $table->decimal('result', 4, 1);
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grandmasters');
    }
};
