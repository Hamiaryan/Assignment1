<?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $employee_id = isset($_POST['employee_id']) ? trim($_POST['employee_id']) : '';
            $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
            $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $telephone = isset($_POST['telephone']) ? trim($_POST['telephone']) : '';
            $department = isset($_POST['department']) ? trim($_POST['department']) : '';
            $salary_per_time = isset($_POST['salary_per_time']) ? (float)$_POST['salary_per_time'] : 0.0;
            $hours_per_month = isset($_POST['hours_per_month']) ? (float)$_POST['hours_per_month'] : 0.0;

            // Compute salaries server-side to avoid trusting client-provided values
            $monthly_salary = $salary_per_time * $hours_per_month;
            $yearly_salary = $monthly_salary * 12;

            require_once("database.php");

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            } else {
                $sql = "INSERT INTO `Employees` (`employee_id`, `first_name`, `last_name`, `email`, `telephone`, `department`, `salary_per_time`, `hours_per_month`, `monthly_salary`, `yearly_salary`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);
                if ($stmt === false) {
                    die("Prepare failed: " . htmlspecialchars(mysqli_error($conn)));
                }

                $bindOk = mysqli_stmt_bind_param(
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

                if ($bindOk === false) {
                    die("Bind failed: " . htmlspecialchars(mysqli_error($conn)));
                }

                $execOk = mysqli_stmt_execute($stmt);

                if ($execOk) {
                    echo "New record created successfully";
                } else {
                    echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt));
                }

                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            }
        }
        ?>