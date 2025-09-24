<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $employee_id = $_POST['employee_id'] ?? '';
        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $telephone = $_POST['telephone'] ?? '';
        $department = $_POST['department'] ?? '';
        $salary_per_time = $_POST['salary_per_time'] ?? '';
        $hours_per_month = $_POST['hours_per_month'] ?? '';

        require_once("database.php");

        if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
        }

        if (!is_numeric($salary_per_time) || !is_numeric($hours_per_month)) {
                echo "Invalid numeric input for salary or hours.";
                exit;
        }

        $salary_per_time = (float)$salary_per_time;
        $hours_per_month = (float)$hours_per_month;
        $monthly_salary = $salary_per_time * $hours_per_month;
        $yearly_salary = $monthly_salary * 12;

        $sql = "INSERT INTO `Employees` (`employee_id`, `first_name`, `last_name`, `email`, `telephone`, `department`, `salary_per_time`, `hours_per_month`, `monthly_salary`, `yearly_salary`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
                echo "Prepare failed: " . mysqli_error($conn);
                mysqli_close($conn);
                exit;
        }

        mysqli_stmt_bind_param(
                $stmt,
                "ssssssdddd",
                $employee_id,
                $first_name,
                $last_name,
                $email,
                $telephone,
                $department,
                $salary_per_time,
                $hours_per_month,
                $monthly_salary,
                $yearly_salary
        );

        $executed = mysqli_stmt_execute($stmt);

        if ($executed) {
                echo "New record created successfully";
        } else {
                echo "Error: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
}
?>