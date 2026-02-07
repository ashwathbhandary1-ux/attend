<?php
session_start();
require_once "../db_connect.php";

/* Example values – replace with your actual session/query values */
$name = $_SESSION['student_name'] ?? "ASHWATH";
$usn  = $_SESSION['student_usn'] ?? "22";

$total_classes = 3;
$present = 1;

$percentage = ($total_classes > 0)
    ? round(($present / $total_classes) * 100, 2)
    : 0;

/* Color logic */
if ($percentage >= 75) {
    $status_text = "Good Attendance";
    $bar_color = "#2ecc71";
} elseif ($percentage >= 50) {
    $status_text = "Average Attendance";
    $bar_color = "#f39c12";
} else {
    $status_text = "Attendance Shortage";
    $bar_color = "#e74c3c";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            width: 420px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        .card h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }

        .usn {
            color: #7f8c8d;
            margin-top: 5px;
        }

        .stats {
            margin-top: 25px;
            text-align: left;
        }

        .stats p {
            margin: 8px 0;
            font-size: 15px;
        }

        .stats span {
            font-weight: bold;
        }

        /* Progress Bar */
        .progress-box {
            margin-top: 20px;
        }

        .progress-bg {
            background: #e0e0e0;
            height: 14px;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: <?= $percentage ?>%;
            background: <?= $bar_color ?>;
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .status-text {
            margin-top: 10px;
            font-weight: bold;
            color: <?= $bar_color ?>;
        }

        /* Buttons */
        .btn-group {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            color: white;
        }

        .btn-blue {
            background: #3498db;
        }

        .btn-green {
            background: #2ecc71;
        }

        .btn-red {
            background: #e74c3c;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

<div class="card">

    <h1>Welcome, <?= $name ?> 👋</h1>
    <div class="usn">USN: <?= $usn ?></div>

    <div class="stats">
        <p>Total Classes: <span><?= $total_classes ?></span></p>
        <p>Classes Attended: <span><?= $present ?></span></p>
        <p>Attendance Percentage: <span><?= $percentage ?>%</span></p>
    </div>

    <div class="progress-box">
        <div class="progress-bg">
            <div class="progress-fill"></div>
        </div>
        <div class="status-text"><?= $status_text ?></div>
    </div>

    <div class="btn-group">
        <a href="change_password.php" class="btn btn-blue">Change Password</a>
        <a href="monthly_report.php" class="btn btn-green">Monthly Report</a>
        <a href="../logout.php" class="btn btn-red">Logout</a>
    </div>

</div>

</body>
</html>
