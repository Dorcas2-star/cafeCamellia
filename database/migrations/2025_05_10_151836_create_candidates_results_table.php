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
        Schema::create('candidates_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("CandidateNationalId");
            $table->string("FirstName");
            $table->string("LastName");
            $table->string("Gender");
            $table->date("DateOfBirth");
            $table->foreignId("postId")->constrained('posts','postId')->onDelete("cascade")->onUpdate('cascade');
            $table->date("ExamDate");
            $table->integer("PhoneNumber");
            $table->integer("Marks");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates_results');
    }
};
