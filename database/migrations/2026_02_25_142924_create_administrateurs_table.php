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
        Schema::create('administrateurs', function (Blueprint $table) {
            $table->id(); // id auto-incrémenté
            $table->string('name', 100);
            $table->string('email')->unique();
            $table->string('password'); // doit être haché lors de l'inscription
            $table->string('telephone', 20)->nullable();
            $table->string('poste', 100)->default('Administrateur');
            $table->string('avatar')->nullable();
            $table->rememberToken(); // pour "remember me"
            $table->timestamps(); // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrateurs');
    }
};


