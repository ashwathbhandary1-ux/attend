<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.html");
    exit;
}

$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Attendance Report</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #fff;
            width: 520px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="month"] {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 25px;
            background: #3498db;
            color: white;
            font-size: 14px;
            cursor: pointer;
            margin-left: 10px;
        }

        button:hover {
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            text-align: center;
        }

        th {
            background: #f4f6f8;
            padding: 12px;
            font-weight: 600;
        }

        td {
            padding: 12px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .percentage {
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }

        .back:hover {
            color: #000;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Monthly Attendance Report</h2>

    <form method="GET">
        <input type="month" name="month" required>
        <button type="submit">View Report</button>
    </form>

<?php
if (isset($_GET['month'])) {

    $month = $_GET['month']; // YYYY-MM
    $start = $month . "-01";
    $end = date("Y-m-t", strtotime($start));

    $query = "
        SELECT 
            COUNT(*) AS total,
            SUM(status='Present') AS present,
            SUM(status='Absent') AS absent
        FROM attendance
        WHERE student_id='$student_id'
        AND date BETWEEN '$start' AND '$end'
    ";

    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    $total = $row['total'];
    $present = $row['present'];
    $absent = $row['absent'];

    $percentage = ($total > 0) 
        ? round(($present / $total) * 100, 2)
        : 0;
?>

    <table>
        <tr>
            <th>Total Classes</th>
            <th>Present</th>
            <th>Absent</th>
            <th>Attendance %</th>
        </tr>
        <tr>
            <td><?= $total ?></td>
            <td><?= $present ?></td>
            <td><?= $absent ?></td>
            <td class="percentage"><?= $percentage ?>%</td>
        </tr>
    </table>

<?php } ?>

    <a href="dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>
