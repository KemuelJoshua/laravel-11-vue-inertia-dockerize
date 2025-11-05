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
        Schema::create('document_setting', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('agency_name');
            $table->string('division');
            $table->string('program');
            $table->string('prepared_position');
            $table->string('unit_head_name');
            $table->string('unit_head_position');
            $table->string('division_chief_name');
            $table->string('supervisor_name');
            $table->string('supervisor_position');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_setting');
    }
};
