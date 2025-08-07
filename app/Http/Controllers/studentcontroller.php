<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('student', compact('students'));
    }


    public function addStudent(Request $request)
    {
        $data = $request->all();
        $data['parttime'] = $request->has('parttime') ? 1 : 0;
        Student::create($data);

        return redirect()->route('home')->with('message', 'Student data add successfully!');
    }
}
