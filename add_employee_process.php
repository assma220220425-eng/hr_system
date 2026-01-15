<?php
include "db.php";

$name = $_POST['name'];
$position = $_POST['position'];
$salary = $_POST['salary'];

$query = "INSERT INTO employees (name, position, salary)
          VALUES ('$name', '$position', '$salary')";

if (mysqli_query($conn, $query)) {
    header("Location: view_employees.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

