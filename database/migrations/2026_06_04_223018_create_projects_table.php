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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
        
            $table->string('title');
            $table->text('description');  
            $table->unsignedBigInteger('department_id');
           $table->foreignId('supervisor_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->enum('status', [
                'Pending',
                'Approved',
                'Completed'
            ])->default('Pending');
        
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
