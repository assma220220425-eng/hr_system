<?php
include "db.php";

$query = "SELECT * FROM employees";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Employees</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container-table">
    <h2>Employee List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Position</th>
            <th>Salary</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['position']."</td>";
                echo "<td>".$row['salary']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No employees found</td></tr>";
        }
        ?>
    </table>

    <a href="add_employee.php" class="back-link">Add New Employee</a>
</div>

</body>
</html>

