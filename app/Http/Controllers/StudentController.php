<?php

namespace App\Http\Controllers;
use App\Models\Student; 
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() 
{ 
    $students = Student::all(); 
    return view('index', compact('students')); 
} 
 
public function store(Request $request) 
{ 
    Student::create([ 
        'name' => $request->name, 
        'email' => $request->email, 
        'age' => $request->age 
    ]); 
 
    return redirect('/'); 
} 
}
