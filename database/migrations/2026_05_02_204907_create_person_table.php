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
        Schema::create('person', function (Blueprint $table) {
        $table->id();
        $table->char('name', 255);
        $table->string('birthday');
        $table->char('sex', 10);
        $table->char('department', 50);
        $table->char('role', 20);
        $table->char('phone', 20); 
        $table->integer('age'); 
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('person');
    }
};
