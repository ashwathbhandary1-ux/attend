<?php
require_once "../db_connect.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Percentage</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        /* ===== TOP BAR ===== */
        .topbar {
            background: #2c3e50;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            background: #e74c3c;
            padding: 6px 12px;
            border-radius: 4px;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            margin-right: 8px;
        }

        select {
            padding: 6px 10px;
            margin-right: 12px;
        }

        button {
            padding: 6px 14px;
            background: #3498db;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background: #34495e;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .green {
            color: #27ae60;
            font-weight: bold;
        }

        .orange {
            color: #f39c12;
            font-weight: bold;
        }

        .red {
            color: #e74c3c;
            font-weight: bold;
        }

        .no-data {
            color: red;
            margin-top: 15px;
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            background: #27ae60;
            padding: 6px 14px;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<!-- ===== TOP BAR ===== -->
<div class="topbar">
    <h2>Attendance Percentage</h2>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

    <form method="post">
        <label>Class:</label>
        <select name="class" required>
            <option value="">-- Select Class --</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="B.COM">B.COM</option>
            <option value="BA">BA</option>
        </select>

        <button type="submit" name="view">View Percentage</button>
    </form>

<?php
if (isset($_POST['view'])) {

    $class = $_POST['class'];

    $query = mysqli_query($conn, "
        SELECT 
            s.name,
            s.usn,
            COUNT(a.attendance_id) AS total_classes,
            SUM(a.status='Present') AS present_days
        FROM attendance a
        JOIN student s ON a.student_id = s.student_id
        WHERE a.class='$class'
        GROUP BY s.student_id
    ");

    if (mysqli_num_rows($query) > 0) {
?>

    <table>
        <tr>
            <th>Student Name</th>
            <th>USN</th>
            <th>Total Classes</th>
            <th>Present</th>
            <th>Attendance %</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($query)) {
            $percentage = ($row['total_classes'] > 0)
                ? round(($row['present_days'] / $row['total_classes']) * 100, 2)
                : 0;

            if ($percentage >= 75) {
                $color = "green";
            } elseif ($percentage >= 50) {
                $color = "orange";
            } else {
                $color = "red";
            }
        ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['usn']; ?></td>
            <td><?= $row['total_classes']; ?></td>
            <td><?= $row['present_days']; ?></td>
            <td class="<?= $color; ?>"><?= $percentage; ?>%</td>
        </tr>
        <?php } ?>
    </table>

<?php
    } else {
        echo "<p class='no-data'>No attendance data available.</p>";
    }
}
?>

    <a href="attendance.php" class="back-btn">← Back to Dashboard</a>

</div>

</body>
</html>
