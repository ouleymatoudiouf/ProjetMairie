<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('decisions', function (Blueprint $table) {
            $table->string('fichier_certificat_pdf')->nullable()->after('fichier_pdf');
        });
    }

    public function down(): void
    {
        Schema::table('decisions', function (Blueprint $table) {
            $table->dropColumn('fichier_certificat_pdf');
        });
    }
};
