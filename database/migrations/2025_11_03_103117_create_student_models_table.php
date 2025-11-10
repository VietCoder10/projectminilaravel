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
        Schema::create('classes', function (Blueprint $table){
            $table->increments('class_id');
            $table->string('classname');
            $table->timestamps();

        });
        Schema::create('students', function (Blueprint $table) {
            $table->increments('student_id');
            $table->string('namestd');
            $table->date('datestd');
            $table->string('codestd');
            $table->string('image_path');
            //foreign key
            $table->unsignedInteger('class_id')->nullable();
            $table->foreign('class_id')->references('class_id')
                ->on('classes')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {  
         Schema::dropIfExists('students');
        Schema::dropIfExists('classes');
      
    }
};
