<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

//Courses
Route::get('/', [CourseController::class, 'showCourses']);
// Add
Route::get("/course/add", [CourseController::class, "addCourse"])->name("add.course.form");
Route::post("/course/save/add", [CourseController::class, "saveCourseAdd"])->name("save.course.add");
// Delete
Route::get("course/delete/{id}", [CourseController::class, "delete"])->name("delete.course");
//Update
Route::get("course/update/{id?}", [CourseController::class, "updateCourse"])->name("update.course.form");
Route::post("/course/save/update/{id}", [CourseController::class, "saveCourseUpdate"])->name("save.course.update");

//Students
Route::get("/students", [StudentController::class, "students"])->name("students.show");
// Add
Route::get("/student/add", [StudentController::class, "addStudent"])->name("add.student.form");
Route::post("/student/save/add", [StudentController::class, "saveStudentAdd"])->name("save.student.add");
// Delete
Route::get("student/delete/{id}", [StudentController::class, "delete"])->name("delete.student");
//Update
Route::get("student/update/{id?}", [StudentController::class, "updateStudent"])->name("update.student.form");
Route::post("/student/save/update/{id}", [StudentController::class, "saveStudentUpdate"])->name("save.student.update");
// Get teachers
Route::get('/get-teachers/{id}', [StudentController::class, 'getTeachers'])->name('get.teachers');

//Teachers
Route::get("/teachers", [TeacherController::class, "teachers"])->name("teachers.show");
// Add
Route::get("/teacher/add", [TeacherController::class, "addTeacher"])->name("add.teacher.form");
Route::post("/teacher/save/add", [TeacherController::class, "saveTeacherAdd"])->name("save.teacher.add");
// Delete
Route::get("teacher/delete/{id}", [TeacherController::class, "delete"])->name("delete.teacher");
//Update
Route::get("teacher/update/{id?}", [TeacherController::class, "updateTeacher"])->name("update.teacher.form");
Route::post("/teacher/save/update/{id}", [TeacherController::class, "saveTeacherUpdate"])->name("save.teacher.update");