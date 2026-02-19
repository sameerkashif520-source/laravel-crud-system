<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function teachers(Request $req)
    {
        $teachers = Teacher::with('course')->get();
        $courses = Course::all();
        return view('teacher', compact("teachers", "courses"));
    }


    function addTeacher()
    {
        $title = "Add Form";
        $courses = Course::all();
        return view("teacherForm", compact("title", "courses"));
    }

    function saveTeacherAdd(Request $req)
    {
        $teacher = new Teacher();
        $teacher->name = $req->teacher_name;
        $teacher->course_id = $req->course_id;
        if ($teacher->save()) {
            return redirect()->route('teachers.show')->with('success', 'Teacher added successfully!');
        } else {
            echo "Insertion Failed!!";
        }
    }

    function updateTeacher($id)
    {
        $title = "Update Form";
        $teacherId = Teacher::findOrFail($id);
        $courses = Course::all();
        return view("teacherForm", compact("teacherId", "title", "courses"));
    }

    function saveTeacherUpdate(Request $req, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->name = $req->teacher_name;
        $teacher->course_id = $req->course_id;
        if ($teacher->save()) {
            return redirect()->route('teachers.show')->with('success', 'Teacher updated successfully!');
        } else {
            echo "Updation Failed!!";
        }
    }

    function delete($id)
    {
        $deleteCourse = Teacher::destroy($id);
        if ($deleteCourse) {
            return redirect()->route('teachers.show')->with('success', 'Teacher Deleted successfully!');
        } else {
            echo "Deletion Failed!!";
        }
    }
}
