<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'config.php';

/* ===== HANDLE INSERT ===== */
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept = $_POST['department'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    mysqli_query($conn, "INSERT INTO employees (name,email,phone,department,role,status)
                         VALUES ('$name','$email','$phone','$dept','$role','$status')");
        mysqli_query($conn, "
    INSERT INTO activities (message) 
    VALUES ('New employee added: $name')
    ");
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<?php include 'includes/sidebar.php'; ?>

<div class="main">

<!-- ===== NAVBAR ===== -->
<?php include 'includes/navbar.php'; ?>

<div class="content">

<!-- ===== HEADER ===== -->
<div class="page-header">
    <h2>Employees</h2>

    <button onclick="openModal('addModal')" class="add-btn">
        <i class="fa fa-plus"></i> Add Employee
    </button>
</div>

<!-- ===== CARD ===== -->
<div class="card-container">

    <!-- FILTER BAR -->
    <div class="filter-bar">
        <input type="text" placeholder="Search by name, email, or role...">

        <select>
            <option>All Departments</option>
            <option>Engineering</option>
            <option>Marketing</option>
            <option>HR</option>
            <option>Sales</option>
        </select>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>Employee</th>
            <th>Role</th>
            <th>Department</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM employees");

        while($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>

            <!-- EMPLOYEE -->
            <td>
                <div class="employee-cell">
                    <div class="avatar">
                        <i class="fa fa-user"></i>
                    </div>

                    <div class="employee-info">
                        <?= $row['name'] ?><br>
                        <small><?= $row['email'] ?></small>
                    </div>
                </div>
            </td>

            <td><?= $row['role'] ?></td>
            <td><?= $row['department'] ?></td>

            <td>
                <span class="status active"><?= $row['status'] ?></span>
            </td>

            <!-- ACTIONS -->
            <td class="actions">

                <i class="fa fa-eye"></i>

                <i class="fa fa-pen"
                   onclick="openEditModal(
                       '<?= $row['id'] ?>',
                       '<?= $row['name'] ?>',
                       '<?= $row['email'] ?>',
                       '<?= $row['phone'] ?>',
                       '<?= $row['department'] ?>',
                       '<?= $row['role'] ?>',
                       '<?= $row['status'] ?>'
                   )">
                </i>

                <a href="delete_employee.php?id=<?= $row['id'] ?>">
                    <i class="fa fa-trash"></i>
                </a>

            </td>

        </tr>
        <?php } ?>

    </table>

</div>

</div>
</div>

<!-- ================= ADD MODAL ================= -->
<div id="addModal" class="modal">
    <div class="modal-box big">

        <h2>Add New Employee</h2>
        <p class="sub-text">Fill in the details to add a new employee</p>

        <form method="POST" class="grid-form">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone">
            </div>

            <div class="form-group">
                <label>Role / Position</label>
                <input type="text" name="role">
            </div>

            <div class="form-group">
                <label>Department *</label>
                <select name="department">
                    <option>Engineering</option>
                    <option>Marketing</option>
                    <option>HR</option>
                    <option>Sales</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn-primary">
                    Add Employee
                </button>

                <button type="button" onclick="closeModal('addModal')" class="btn-secondary">
                    Cancel
                </button>
            </div>

        </form>

    </div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div id="editModal" class="modal">
    <div class="modal-box big">

        <h2>Edit Employee</h2>
        <p class="sub-text">Update employee information below</p>

        <form method="POST" action="edit_employee.php" class="grid-form">

            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" id="edit_name" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" id="edit_email" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" id="edit_phone">
            </div>

            <div class="form-group">
                <label>Role / Position</label>
                <input type="text" name="role" id="edit_role">
            </div>

            <div class="form-group">
                <label>Department *</label>
                <select name="department" id="edit_department">
                    <option>Engineering</option>
                    <option>Marketing</option>
                    <option>HR</option>
                    <option>Sales</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Update Employee
                </button>

                <button type="button" onclick="closeModal('editModal')" class="btn-secondary">
                    Cancel
                </button>
            </div>

        </form>

    </div>
</div>

<!-- ===== JS ===== -->
<script>
function openModal(id) {
    document.getElementById(id).classList.add("show");
}

function closeModal(id) {
    document.getElementById(id).classList.remove("show");
}

function openEditModal(id, name, email, phone, department, role, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_department').value = department;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_status').value = status;

    openModal('editModal');
}
</script>

</body>
</html>