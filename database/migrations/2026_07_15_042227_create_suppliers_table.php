<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);

            $table->foreignId('jantina_id')
                ->constrained('jantinas')
                ->restrictOnDelete();

            $table->string('company_name', 150);
            $table->string('email', 150)->unique();
            $table->string('phone', 30);
            $table->string('state', 50);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
