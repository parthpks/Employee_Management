<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

<h2>EMS Portal</h2>
<p>Employee Management</p>

<ul>
    <li>
        <a href="index.php" class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>">
            🏠 Dashboard
        </a>
    </li>

    <li>
        <a href="employees.php" class="<?= ($currentPage == 'employees.php') ? 'active' : '' ?>">
            👨‍💼 Employees
        </a>
    </li>

    <li>
        <a href="department.php" class="<?= ($currentPage == 'department.php') ? 'active' : '' ?>">
            🏢 Departments
        </a>
    </li>

    <li>
        <a href="attendance.php" class="<?= ($currentPage == 'attendance.php') ? 'active' : '' ?>">
            📊 Attendance
        </a>
    </li>

    <li>
        <a href="leave.php" class="<?= ($currentPage == 'leave.php') ? 'active' : '' ?>">
            📄 Leave Requests
        </a>
    </li>
</ul>

</div>