<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'config.php';

$date = date('Y-m-d');

/* ===== HANDLE ATTENDANCE ===== */
if(isset($_POST['mark'])) {

    $emp_id = $_POST['emp_id'];
    $status = $_POST['status'];

    // 🔥 Get employee name
    $emp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM employees WHERE id='$emp_id'"));
    $name = $emp['name'];

    // delete old (ensures 1 record per day)
    mysqli_query($conn, "
        DELETE FROM attendance 
        WHERE employee_id='$emp_id' AND date='$date'
    ");

    // insert new
    $result = mysqli_query($conn, "
        INSERT INTO attendance (employee_id, status, date)
        VALUES ('$emp_id', '$status', '$date')
    ");

    // ✅ Log activity
    if($result){
        mysqli_query($conn, "
            INSERT INTO activities (message) 
            VALUES ('Attendance marked: $name - $status')
        ");
    }
}

/* ===== CLEAN OLD INVALID DATA (IMPORTANT) ===== */
mysqli_query($conn, "
DELETE FROM attendance 
WHERE employee_id NOT IN (SELECT id FROM employees)
");

/* ===== COUNTS (FIXED USING JOIN) ===== */
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM employees"));

$present = mysqli_num_rows(mysqli_query($conn, "
SELECT DISTINCT a.employee_id 
FROM attendance a
JOIN employees e ON a.employee_id = e.id
WHERE a.status='Present' AND a.date='$date'
"));

$absent = mysqli_num_rows(mysqli_query($conn, "
SELECT DISTINCT a.employee_id 
FROM attendance a
JOIN employees e ON a.employee_id = e.id
WHERE a.status='Absent' AND a.date='$date'
"));

$late = mysqli_num_rows(mysqli_query($conn, "
SELECT DISTINCT a.employee_id 
FROM attendance a
JOIN employees e ON a.employee_id = e.id
WHERE a.status='Late' AND a.date='$date'
"));

?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/navbar.php'; ?>

<div class="content">

<h2>Attendance</h2>
<p class="sub-text">Marking attendance for: <?= date("l, F d, Y") ?></p>

<!-- ===== CARDS ===== -->
<div class="cards-attendance">
    <div class="card small">Total <b><?= $total ?></b></div>
    <div class="card small green">Present <b><?= $present ?></b></div>
    <div class="card small red">Absent <b><?= $absent ?></b></div>
    <div class="card small yellow">Late <b><?= $late ?></b></div>
</div>

<!-- ===== TABLE ===== -->
<table>
<tr>
    <th>Employee</th>
    <th>Department</th>
    <th>Status</th>
    <th>Mark Attendance</th>
</tr>

<?php
$employees = mysqli_query($conn, "SELECT * FROM employees");

while($emp = mysqli_fetch_assoc($employees)) {

    $emp_id = $emp['id'];

    // get today's attendance
    $res = mysqli_query($conn, "
        SELECT * FROM attendance 
        WHERE employee_id='$emp_id' AND date='$date'
    ");

    $row = mysqli_fetch_assoc($res);
    $status = $row['status'] ?? 'Not Marked';
?>

<tr>
    <td><?= $emp['name'] ?></td>
    <td><?= $emp['department'] ?></td>

    <td>
        <span class="status <?= strtolower(str_replace(' ', '-', $status)) ?>">
            <?= $status ?>
        </span>
    </td>

    <td>

        <!-- PRESENT -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="emp_id" value="<?= $emp_id ?>">
            <input type="hidden" name="status" value="Present">
            <button name="mark" class="btn green">✔</button>
        </form>

        <!-- LATE -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="emp_id" value="<?= $emp_id ?>">
            <input type="hidden" name="status" value="Late">
            <button name="mark" class="btn yellow">⏰</button>
        </form>

        <!-- ABSENT -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="emp_id" value="<?= $emp_id ?>">
            <input type="hidden" name="status" value="Absent">
            <button name="mark" class="btn red">✖</button>
        </form>

    </td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>