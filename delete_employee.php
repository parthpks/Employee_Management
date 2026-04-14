<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'config.php';

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    // 🔥 Get name BEFORE delete (important)
    $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM employees WHERE id='$id'"));
    $name = $res['name'] ?? 'Unknown';

    // 🔥 Delete employee
    $result = mysqli_query($conn, "DELETE FROM employees WHERE id='$id'");

    // ✅ Log only if success
    if($result){
        mysqli_query($conn, "
        INSERT INTO activities (message) 
        VALUES ('Employee deleted: $name')
        ");
    }

    header("Location: employees.php");
    exit();
}
?>