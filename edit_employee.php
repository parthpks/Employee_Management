<?php
include 'config.php';

/* ===== UPDATE EMPLOYEE ===== */
if(isset($_POST['id'])) {

    $id     = $_POST['id'];
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $dept   = $_POST['department'];
    $role   = $_POST['role'];
    $status = $_POST['status'];

    $query = "UPDATE employees 
              SET name='$name',
                  email='$email',
                  phone='$phone',
                  department='$dept',
                  role='$role',
                  status='$status'
              WHERE id='$id'";

 $result = mysqli_query($conn, $query);

if($result){
    mysqli_query($conn, "
    INSERT INTO activities (message) 
    VALUES ('Employee updated: $name')
    ");
}

    // redirect back
    header("Location: employees.php");
    exit();
}
?>