<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //

    public function loadGraphPage(){
       $student_data = Student::all();
       //Crear labels y datos
       $labels = [];
       $data = [];
       foreach($student_data as $value){
           $labels[] = $value['student_name'];
           $data[] = $value['exam_marks'];
       }
       return view('admin.graph-page')
       ->with('labels', $labels)
       ->with('data',$data);
   }

}