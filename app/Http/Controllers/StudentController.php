<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    function students()
    {
        $students = Student::with('course')->get();
        $courses = Course::all();
        return view("student", compact('students', 'courses'));
    }

    function addStudent()
    {
        $courses = Course::all();
        $title = 'Add Form';
        return view('studentForm', compact('courses', 'title'));
    }

    function saveStudentAdd(Request $req)
    {
        $student = new Student();
        $student->name = $req->student_name;
        $student->course_id = $req->course_id;
        $student->teacher_id = $req->teacher_id;
        $student->save();
        return redirect()->route('students.show')->with('success', 'Student Enrolled!');
    }

    function updateStudent($id)
    {
        $courses = Course::all();
        $updateStudents = Student::findOrFail($id);
        $title = 'Update Form';
        return view('studentForm', compact('courses', 'title', 'updateStudents'));
    }

    function saveStudentUpdate(Request $req, $id)
    {
        $student = Student::findOrFail($id);
        $student->name = $req->student_name;
        $student->course_id = $req->course_id;
        $student->teacher_id = $req->teacher_id;

        $student->save();

        return redirect()->route('students.show')->with('success', 'Student updated successfully!');
    }

    function delete($id)
    {
        $deleteStudent = Student::destroy($id);
        if ($deleteStudent) {
            return redirect()->route('students.show');
        } else {
            echo 'Deletion Failed!!';
        }
    }

    function getTeachers($id)
    {
        $teachers = Teacher::where('course_id', $id)->get();
        return response()->json($teachers);
    }
}
