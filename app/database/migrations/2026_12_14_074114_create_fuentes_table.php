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
        Schema::create('fuentes', function (Blueprint $table) {
            $table->id();
            $table->integer('objectId')->nullable();
            $table->string('calle')->nullable();
            $table->string('codigo')->nullable();
            $table->string('foto_url')->nullable();
            $table->string('foto_local')->nullable();
            $table->double('geometry_X')->nullable();
            $table->double('geometry_Y')->nullable();
            $table->timestamps();
            });
            }
            
            /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuentes');
    }
};
