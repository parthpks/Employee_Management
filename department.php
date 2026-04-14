<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'config.php';

/* ===== GET ALL EMPLOYEES ===== */
$result = mysqli_query($conn, "SELECT * FROM employees");

/* ===== GROUP BY DEPARTMENT ===== */
$departments = [];

while($row = mysqli_fetch_assoc($result)) {
    $dept = $row['department'];

    if(!isset($departments[$dept])) {
        $departments[$dept] = [];
    }

    $departments[$dept][] = $row;
}

/* ===== DEFAULT DEPARTMENTS ===== */
$defaultDepartments = ['Engineering', 'Marketing', 'HR', 'Sales'];

foreach($defaultDepartments as $dept) {
    if(!isset($departments[$dept])) {
        $departments[$dept] = [];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/navbar.php'; ?>

<div class="content">

<h2 class="page-title">Departments</h2>

<p class="sub-text">Total Departments: <?= count($departments) ?></p>

<div class="dept-grid">

<?php foreach($departments as $deptName => $employees): ?>

    <?php
    // ===== FIND MANAGER =====
    $manager = null;

    foreach($employees as $emp) {
        if(stripos($emp['role'], 'manager') !== false) {
            $manager = $emp;
            break;
        }
    }
    ?>

    <div class="dept-card">

        <!-- HEADER -->
        <div class="dept-header">
            <span class="dept-icon">🏢</span>

            <span class="members">
                <?= count($employees) ?> members
            </span>
        </div>

        <!-- DEPARTMENT NAME -->
        <h3><?= $deptName ?></h3>

        <!-- MANAGER -->
        <p class="manager">
            Manager: <?= $manager ? $manager['name'] : 'Not Assigned' ?>
        </p>

        <!-- TEAM MEMBERS -->
        <div class="team">
            <?php if(count($employees) > 0): ?>

                <?php foreach($employees as $emp): ?>

                    <?php
                    // skip manager from list
                    if($manager && $emp['id'] == $manager['id']) continue;
                    ?>

                    <p>
                        <?= $emp['name'] ?> - <?= $emp['role'] ?>
                    </p>

                <?php endforeach; ?>

            <?php else: ?>
                <p>No members yet</p>
            <?php endif; ?>
        </div>

    </div>

<?php endforeach; ?>

</div>

</div>
</div>

</body>
</html>