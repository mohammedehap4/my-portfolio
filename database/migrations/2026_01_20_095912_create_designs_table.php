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
       Schema::create('designs', function (Blueprint $table) {
        $table->id();
        
        // ربط التصميم بقسم معين
        $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
        
        $table->string('title'); //  
        $table->string('image'); // 
        $table->text('description')->nullable(); //  
        $table->integer('views_count')->default(0); //    
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
