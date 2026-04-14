<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'config.php';

/* ===== APPLY LEAVE ===== */
if(isset($_POST['apply_leave'])) {

    $emp_id = $_POST['employee_id'];
    $type   = $_POST['leave_type'];
    $start  = $_POST['start_date'];
    $end    = $_POST['end_date'];
    $reason = $_POST['reason'];

    mysqli_query($conn, "
        INSERT INTO leave_requests 
        (employee_id, leave_type, start_date, end_date, reason, status)
        VALUES ('$emp_id','$type','$start','$end','$reason','Pending')
    ");

    // 🔥 LOG ACTIVITY
    $emp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM employees WHERE id='$emp_id'"));
    $name = $emp['name'];

    mysqli_query($conn, "
        INSERT INTO activities (message) 
        VALUES ('Leave applied by $name')
    ");

    header("Location: leave.php");
    exit();
}

/* ===== HANDLE ACTIONS ===== */
if(isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    $leave = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT l.*, e.name 
        FROM leave_requests l
        JOIN employees e ON l.employee_id = e.id
        WHERE l.id='$id'
    "));

    $name = $leave['name'];

    if($action == 'approve') {
        mysqli_query($conn, "UPDATE leave_requests SET status='Approved' WHERE id='$id'");

        mysqli_query($conn, "
            INSERT INTO activities (message) 
            VALUES ('Leave approved for $name')
        ");
    }
    elseif($action == 'reject') {
        mysqli_query($conn, "UPDATE leave_requests SET status='Rejected' WHERE id='$id'");

        mysqli_query($conn, "
            INSERT INTO activities (message) 
            VALUES ('Leave rejected for $name')
        ");
    }
    elseif($action == 'reset') {
        mysqli_query($conn, "UPDATE leave_requests SET status='Pending' WHERE id='$id'");

        mysqli_query($conn, "
            INSERT INTO activities (message) 
            VALUES ('Leave reset for $name')
        ");
    }

    header("Location: leave.php");
    exit();
}

/* ===== COUNTS ===== */
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leave_requests"));
$approved = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leave_requests WHERE status='Approved'"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leave_requests WHERE status='Pending'"));
$rejected = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leave_requests WHERE status='Rejected'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave Requests</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/navbar.php'; ?>

<div class="content">

<!-- HEADER WITH BUTTON -->
<div class="top-bar">
    <h2>Leave Requests</h2>

    <button onclick="openModal('leaveModal')" class="add-btn">
        + Apply Leave
    </button>
</div>

<p class="sub-text">Total Requests: <?= $total ?></p>

<!-- ===== CARDS ===== -->
<div class="cards-attendance">
    <div class="card small">Total <b><?= $total ?></b></div>
    <div class="card small green">Approved <b><?= $approved ?></b></div>
    <div class="card small yellow">Pending <b><?= $pending ?></b></div>
    <div class="card small red">Rejected <b><?= $rejected ?></b></div>
</div>

<!-- ===== TABLE ===== -->
<table>
<tr>
    <th>Employee</th>
    <th>Leave Type</th>
    <th>Duration</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php
$query = mysqli_query($conn, "
SELECT l.*, e.name 
FROM leave_requests l
JOIN employees e ON l.employee_id = e.id
");

while($row = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><?= $row['name'] ?></td>

    <td><?= $row['leave_type'] ?></td>

    <td>
        <?= date("M d", strtotime($row['start_date'])) ?> - 
        <?= date("M d", strtotime($row['end_date'])) ?>
    </td>

    <td><?= $row['reason'] ?></td>

    <td>
        <span class="status <?= strtolower($row['status']) ?>">
            <?= $row['status'] ?>
        </span>
    </td>

    <td>
        <?php if($row['status'] == 'Pending'): ?>

            <a href="?action=approve&id=<?= $row['id'] ?>" class="btn green">Approve</a>
            <a href="?action=reject&id=<?= $row['id'] ?>" class="btn red">Reject</a>

        <?php else: ?>

            <a href="?action=reset&id=<?= $row['id'] ?>" class="btn">Reset</a>

        <?php endif; ?>
    </td>
</tr>

<?php } ?>

</table>

</div>
</div>

<!-- ================= APPLY LEAVE MODAL ================= -->
<div id="leaveModal" class="modal">
    <div class="modal-box big">

        <h2>Apply Leave</h2>
        <p class="sub-text">Submit a leave request</p>

        <form method="POST" class="grid-form">

            <div class="form-group">
                <label>Employee</label>
                <select name="employee_id" required>
                    <?php
                    $emps = mysqli_query($conn, "SELECT * FROM employees");
                    while($e = mysqli_fetch_assoc($emps)){
                        echo "<option value='{$e['id']}'>{$e['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Leave Type</label>
                <select name="leave_type">
                    <option>Vacation</option>
                    <option>Sick Leave</option>
                    <option>Personal</option>
                </select>
            </div>

            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="start_date" required>
            </div>

            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="end_date" required>
            </div>

            <div class="form-group">
                <label>Reason</label>
                <textarea name="reason" required></textarea>
            </div>

            <div class="form-actions">
                <button name="apply_leave" class="btn-primary">Submit</button>
                <button type="button" onclick="closeModal('leaveModal')" class="btn-secondary">Cancel</button>
            </div>

        </form>

    </div>
</div>

<!-- JS -->
<script>
function openModal(id) {
    document.getElementById(id).classList.add("show");
}
function closeModal(id) {
    document.getElementById(id).classList.remove("show");
}
</script>

</body>
</html>