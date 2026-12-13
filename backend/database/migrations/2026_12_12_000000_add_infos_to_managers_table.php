<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('managers', function (Blueprint $table) {
            $table->string('nom', 60);
            $table->string('prenom', 60);
            $table->string('matricule', 20)->unique();
            $table->string('telephone', 20);
        });
    }

    public function down(): void
    {
        Schema::table('managers', function (Blueprint $table) {
            $table->dropUnique(['matricule']);
            $table->dropColumn(['nom', 'prenom', 'matricule', 'telephone']);
        });
    }
};
