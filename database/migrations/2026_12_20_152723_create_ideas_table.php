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
        Schema::create('ideas', function (Blueprint $table) {
            $table->id();
            $table->text('description'); 
            /**
     * # we can add a new column here and run (php artisan migrate:refresh) or 
     * we run (make:migration) and add a new column in the new file; migration is usefull when you collaborate 
     * and it shows how the table evolves that modifies the original table creation, 
     * followed by (migrate)
     */
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ideas');
    }
};
