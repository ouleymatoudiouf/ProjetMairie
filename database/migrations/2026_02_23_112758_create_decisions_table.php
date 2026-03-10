<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('decisions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_decision');
            $table->enum('type_decision', [
                'Recrutement',
                'Avancement',
                'Retraite'
            ]);
            $table->date('date_decision');
            $table->date('date_effet');

            $table->foreignId('agent_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('fichier_pdf')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
    }
};
