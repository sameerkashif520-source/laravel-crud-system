<aside class="sidebar">
    <div class="sidebar-header">
        School System
    </div>
    <ul class="nav-links">
        <li><a href="/" class="active">Courses</a></li>
        <li><a href="{{ route('students.show') }}">Students</a></li>
        <li><a href="{{ route('teachers.show') }}">Teachers</a></li>
    </ul>
</aside>

<main class="main-content">

    <div class="page-header">
        <h1 class="page-title">{{ @$title }}</h1>
        <a href="/" class="btn-add">Back to List</a>
    </div>

    <div class="table-container" style="max-width: 600px; padding: 40px; margin: 0 auto;">
        <form action="{{ !empty($courses) ? route('save.course.update', $courses->id) : route('save.course.add') }}"
            method="post">
            @csrf
            <div style="margin-bottom: 25px;">
                <label for="course_name"
                    style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 10px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">
                    Course Name
                </label>
                <input type="text" id="course_name" name="course_name"
                    placeholder="Enter course name (e.g. Data Science)"
                    style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; color: #4a5568; outline: none; transition: all 0.3s;"
                    value="{{ old('course_name', !empty($courses) ? $courses->course_name : '') }}" required>
            </div>

            <div style="margin-bottom: 25px;">
                <label for="course_name"
                    style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 10px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">
                    Credit Hours
                </label>
                <input type="text" id="course_name" name="course_credit_hours"
                    placeholder="Enter course credit hours (e.g. 1,2,3)"
                    style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; color: #4a5568; outline: none; transition: all 0.3s;"
                    value="{{ old('course_credit_hours', !empty($courses) ? $courses->course_credit_hours : '') }}"
                    required>
            </div>

            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                <a href="{{ !empty($courses) ? route('update.course.form', $courses->id) : route('add.course.form') }}"
                    class="btn-cancel"
                    style="padding: 10px 20px; border-radius: 6px; font-weight: 600; transition: all 0.3s; text-align: center; background-color: #95a5a6; color: white;">
                    Cancel
                </a>

                <button type="submit" class="btn-add" style="border: none; cursor: pointer; flex: 1;">
                    Save Course
                </button>
            </div>
        </form>
    </div>

</main>

<style>
    /* --- Your Final Theme Styles --- */
    body {
        margin: 0;
        background-color: #f4f7f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    a {
        text-decoration: none;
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
        flex: 1;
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

    .btn-add {
        background-color: #27ae60;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: background-color 0.3s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-add:hover {
        background-color: #219150;
        transform: translateY(-1px);
    }

    /* Cancel Button Hover Effect */
    .btn-cancel:hover {
        background-color: #7f8c8d !important;
        transform: translateY(-1px);
    }

    .table-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    input:focus {
        border-color: #3498db !important;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
</style>
