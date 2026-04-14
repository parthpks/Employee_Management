<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<?php include 'includes/navbar.php'; ?>

<div class="content">

<h2 class="page-title">Dashboard</h2>

<!-- ===== TOP CARDS ===== -->
<div class="cards">

    <div class="card">
        <div class="icon blue">👥</div>
        <div>
            <p>Total Employees</p>
            <h3><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM employees")) ?></h3>
        </div>
    </div>

    <div class="card">
        <div class="icon cyan">🏢</div>
        <div>
            <p>Departments</p>
            <h3>6</h3>
        </div>
    </div>

    <div class="card">
        <div class="icon green">📅</div>
        <div>
            <p>Attendance Today</p>
            <h3>6/8</h3>
        </div>
    </div>

    <div class="card">
        <div class="icon purple">⏱</div>
        <div>
            <p>Recent Activities</p>
            <h3>
                <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM activities")) ?>
            </h3>
        </div>
    </div>

</div>

<!-- ===== LOWER SECTION ===== -->
<div class="dashboard-grid">

    <!-- LEFT: ACTIVITY -->
    <div class="activity-card">
        <h3>Recent Activity</h3>

        <ul class="activity-list">
            <?php
            $activities = mysqli_query($conn, "
                SELECT * FROM activities 
                ORDER BY created_at DESC 
                LIMIT 5
            ");

            while($a = mysqli_fetch_assoc($activities)) {
                echo "
                <li>
                    <span class='dot'></span>
                    <div>
                        {$a['message']} <br>
                        <small>{$a['created_at']}</small>
                    </div>
                </li>";
            }
            ?>
        </ul>
    </div>

    <!-- RIGHT SIDE -->
    <div>

        <!-- ===== ORIGINAL QUICK OVERVIEW (UNCHANGED) ===== -->
        <div class="overview-card">
            <h3>Quick Overview</h3>

            <div class="box blue-bg">
                Active Employees 
                <b><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM employees")) ?></b>
            </div>

            <div class="box cyan-bg">
                Avg Department Size 
                <b>
                    <?php
                    $emp = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM employees"));
                    $dept = 6;
                    echo $dept > 0 ? round($emp/$dept) : 0;
                    ?>
                </b>
            </div>

            <div class="box green-bg">
                Attendance Rate 
                <b>75%</b>
            </div>

        </div>

        <!-- ===== NEW: DEPARTMENT OVERVIEW (ADDED BELOW) ===== -->
        <div class="overview-card" style="margin-top:20px;">
            <h3>Department Overview</h3>

            <?php
            $departments = mysqli_query($conn, "
                SELECT department, COUNT(*) as total 
                FROM employees 
                GROUP BY department
            ");

            while($d = mysqli_fetch_assoc($departments)) {
            ?>
                <div class="box dept-box">
                    <?= $d['department'] ?>
                    <b><?= $d['total'] ?> Employees</b>
                </div>
            <?php } ?>

        </div>

    </div>

</div>

</div>
</div>

</body>
</html>