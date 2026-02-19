<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    function showCourses(Request $req)
    {
        $coursesData = Course::all();
        return view("course", compact("coursesData"));
    }

    function addCourse()
    {
        $title = "Add course";
        return view("courseForm", compact('title'));
    }

    function saveCourseAdd(Request $req)
    {
        $coursesInsertion = new Course();
        $coursesInsertion->course_name = $req->course_name;
        $coursesInsertion->course_credit_hours = $req->course_credit_hours;
        if ($coursesInsertion->save()) {
            return redirect("/");
        } else {
            echo "Course insertion failed";
        }
    }

    function updateCourse($id)
    {
        $title = "Update course";
        $courses = Course::findOrFail($id);
        return view("courseForm", compact("courses", "title"));
    }

    function saveCourseUpdate(Request $req, $id)
    {
        $updateCourses = Course::findOrFail($id);
        $updateCourses->course_name = $req->course_name;
        $updateCourses->course_credit_hours = $req->course_credit_hours;
        if ($updateCourses->save()) {
            return redirect("/");
        } else {
            echo "Course updation failed";
        }
    }

    function delete($id)
    {
        $deleteCourse = Course::destroy($id);
        if ($deleteCourse) {
            return redirect('/');
        } else {
            echo "Deletion Failed";
        }
    }
}
