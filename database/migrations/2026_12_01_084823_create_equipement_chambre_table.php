<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('equipement_chambre', function (Blueprint $table) {
            $table->foreignId('room_id')->constrained('chambres');
            $table->foreignId('equipement_id')->constrained('equipements');

            $table->primary(['room_id', 'equipement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipement_chambre');
    }

};
