<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Employee</h2>
<div class="container">
    <h2>Add Employee</h2>
    <form method="post" action="add_employee_process.php">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Position</label>
        <input type="text" name="position" required>

        <label>Salary</label>
        <input type="number" name="salary" required>

        <input type="submit" value="Add Employee">
    </form>

    <a href="view_employees.php">View Employees</a>
</div>


</body>
</html>

