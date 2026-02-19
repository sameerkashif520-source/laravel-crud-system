<aside class="sidebar">
    <div class="sidebar-header">
        School System
    </div>
    <ul class="nav-links">
        <li><a href="/">Courses</a></li>
        <li><a href="{{ route('students.show') }}" class="active">Students</a></li>
        <li><a href="{{ route('teachers.show') }}">Teachers</a></li>
    </ul>
</aside>

<main class="main-content">

    <div class="page-header">
        <h1 class="page-title">{{ @$title }}</h1>
        <a href="{{ route('students.show') }}" class="btn-back">Back to List</a>
    </div>

    <div class="table-container" style="max-width: 600px; padding: 40px; margin: 0 auto;">
        <form
            action="{{ !empty($updateStudents) ? route('save.student.update', $updateStudents) : route('save.student.add') }}"
            method="post">
            @csrf

            <div style="margin-bottom: 25px;">
                <label for="student_name"
                    style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 10px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">
                    Student Name
                </label>
                <input type="text" id="student_name" name="student_name" placeholder="Enter student's full name"
                    style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; color: #4a5568; outline: none; transition: all 0.3s;"
                    required value="{{ old('student_name', !empty($updateStudents) ? $updateStudents->name : '') }}">
            </div>

            <div style="margin-bottom: 25px;">
                <label for="course_id"
                    style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 10px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">
                    Select Course
                </label>
                <select id="course_id" name="course_id"
                    style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; color: #4a5568; outline: none;"
                    required>
                    <option value="" disabled>Choose a course...</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ (old('course_id', @$student->course_id) == $course->id) ? 'selected' : '' }}>
                            {{ $course->course_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                <label for="teacher_id"
                    style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 10px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">
                    Assigned Teacher
                </label>
                <select id="teacher_id" name="teacher_id"
                    style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; color: #4a5568; background-color: #f9f9f9; outline: none;"
                    required>
                    <option value="" disabled>Select course first...</option>
                </select>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <script>
                $(document).ready(function () {
                    var currentTeacherId = "{{ old('teacher_id', @$student->teacher_id) }}";
                    function loadTeachers(courseId, selectedTeacherId = null) {
                        if (courseId) {
                            $.ajax({
                                url: '/get-teachers/' + courseId,
                                type: "GET",
                                success: function (data) {
                                    $('#teacher_id').html('<option value="" disabled>Select Teacher</option>');
                                    $.each(data, function (key, teacher) {
                                        var isSelected = (teacher.id == selectedTeacherId) ? 'selected' : '';
                                        $('#teacher_id').append('<option value="' + teacher.id + '" ' + isSelected + '>' + teacher.name + '</option>');
                                    });
                                }
                            });
                        }
                    }
                    $('#course_id').on('change', function () {
                        loadTeachers($(this).val());
                    });
                    var initialCourse = $('#course_id').val();
                    if (initialCourse) {
                        loadTeachers(initialCourse, currentTeacherId);
                    }
                });
            </script>

            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                <a href="{{ !empty($updateStudents) ? route('update.student.form', $updateStudents->id) : route('add.student.form') }}"
                    class="btn-cancel"
                    style="padding: 10px 20px; border-radius: 6px; font-weight: 600; transition: all 0.3s; text-align: center; background-color: #95a5a6; color: white; text-decoration: none;">
                    Cancel
                </a>

                <button type="submit" class="btn-add" style="border: none; cursor: pointer; flex: 1; font-size: 1rem;">
                    Save Student
                </button>
            </div>
        </form>
    </div>

</main>

<style>
    body {
        margin: 0;
        background-color: #f4f7f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .sidebar {
        width: 260px;
        background-color: #2c3e50;
        color: #ecf0f1;
        display: flex;
        flex-direction: column;
        padding: 20px 0;
        position: fixed;
        height: 100%;
        left: 0;
        top: 0;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }

    .sidebar-header {
        text-align: center;
        padding: 0 20px 30px;
        font-size: 1.5rem;
        font-weight: bold;
        letter-spacing: 1px;
        border-bottom: 1px solid #34495e;
        margin-bottom: 20px;
    }

    .nav-links {
        list-style: none;
        padding: 0;
    }

    .nav-links li a {
        display: block;
        padding: 15px 30px;
        font-size: 1.1rem;
        color: #ecf0f1;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
        text-decoration: none;
    }

    .nav-links li a:hover {
        background-color: #34495e;
        padding-left: 35px;
    }

    .nav-links li a.active {
        background-color: #34495e;
        border-left-color: #3498db;
    }

    .main-content {
        margin-left: 260px;
        padding: 40px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-title {
        font-size: 2rem;
        color: #2c3e50;
    }

    .btn-add,
    .btn-back {
        background-color: #27ae60;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: background-color 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-add:hover {
        background-color: #219150;
        transform: translateY(-1px);
    }

    .btn-cancel:hover {
        background-color: #7f8c8d !important;
        transform: translateY(-1px);
    }

    .table-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    input:focus,
    select:focus {
        border-color: #3498db !important;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
</style>