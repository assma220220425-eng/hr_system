<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>
<p>Your role: <?php echo $_SESSION['role']; ?></p>

<a href="add_employee.php">Add Employee</a><br>
<a href="view_employees.php">View Employees</a>
