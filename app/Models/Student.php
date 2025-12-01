<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    public function up(): void{
        Schema::create('students',function (Blueprint $table){
            $table->id();
            $table->string('student_name');
            $table->string('exam_name');
            $table->double('exam_marks');
            $table->timestamps();
        });
    }
}