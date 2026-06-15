<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required'
        ]);

        Student::create($request->all());

        return redirect('/students')
            ->with('success', 'Student created successfully.');
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();

        return redirect('/students')
            ->with('success', 'Student delete success.');
    }
}