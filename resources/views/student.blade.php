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
        <h1 class="page-title">Student Management</h1>
        <a href="{{ route('add.student.form') }}" class="btn-add">+ Add Student</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="25%">Student Name</th>
                    <th width="25%">Enrolled Course</th>
                    <th width="20%">Teacher</th>
                    <th width="15%">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>

                        <td>{{ $student->course->course_name ?? 'No Course' }}</td>

                        <td>{{ $student->teacher->name ?? 'No Teacher' }}</td>

                        <td>
                            <a href="{{ route('update.student.form', $student->id) }}" class="action-link edit">Edit</a>
                            <a href="{{ route('delete.student', $student->id) }}" class="action-link delete">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</main>

<style>
    a {
        text-decoration: none;
        color: inherit;
    }

    .sidebar {
        width: 260px;
        background-color: #2c3e50;
        /* Dark Blue-Grey */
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
        display: flex;
        flex-direction: column;
    }

    .nav-links li a {
        display: block;
        padding: 15px 30px;
        font-size: 1.1rem;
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
        /* Active Accent */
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
        /* Green */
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

    .table-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    thead {
        background-color: #3498db;
        color: white;
    }

    th,
    td {
        padding: 15px 20px;
    }

    th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    tr {
        border-bottom: 1px solid #eee;
        transition: background-color 0.2s;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
    }

    .action-link {
        font-size: 0.9rem;
        font-weight: 600;
        margin-right: 15px;
        cursor: pointer;
    }

    .edit {
        color: #f39c12;
    }

    .edit:hover {
        text-decoration: underline;
    }

    .delete {
        color: #e74c3c;
    }

    .delete:hover {
        text-decoration: underline;
    }

    .credit-badge {
        background-color: #e8f6f3;
        color: #1abc9c;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }
</style>