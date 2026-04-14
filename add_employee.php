<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'config.php';

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept = $_POST['department'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    $query = "INSERT INTO employees (name,email,phone,department,role,status)
              VALUES ('$name','$email','$phone','$dept','$role','$status')";

    mysqli_query($conn, $query);

    header("Location: employees.php");
}
?>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone">
    
    <select name="department">
        <option>Engineering</option>
        <option>Marketing</option>
    </select>

    <input type="text" name="role" placeholder="Role">

    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select>

    <button name="submit">Add Employee</button>
</form>