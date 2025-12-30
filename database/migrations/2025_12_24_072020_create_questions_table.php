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
    Schema::create('questions', function (Blueprint $table) {
        $table->id();
        $table->text('question');
        $table->enum('type', ['mcq', 'short_answer', 'code'])->default('mcq');
        
        // MCQ options (JSON: ["A) Option1", "B) Option2"])
        $table->json('options')->nullable();
        
        // Correct answer(s) for auto-grading
        $table->json('correct_answer')->nullable(); // ["A", "C"] or "exact text"
        
      
        $table->string('skill');
        $table->text('expected_format')->nullable();
        $table->text('ai_rubric')->nullable();
        $table->timestamps();
    });
}

};
