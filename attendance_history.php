<?php
require_once "../db_connect.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance History</title>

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

        /* ===== FORM ===== */
        label {
            font-weight: bold;
            margin-right: 6px;
        }

        select, input[type="date"] {
            padding: 6px 10px;
            margin-right: 10px;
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

        /* ===== TABLE ===== */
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

        table tr:hover {
            background: #f2f2f2;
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
    <h2>Attendance History</h2>
    <a href="../logout.php">Logout</a>
</div>

<!-- ===== MAIN CONTAINER ===== -->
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

        <label>Date:</label>
        <input type="date" name="date" required>

        <button type="submit" name="view">View Attendance</button>
    </form>

    <?php
    if (isset($_POST['view'])) {

        $class = $_POST['class'];
        $date  = $_POST['date'];

        $query = mysqli_query($conn, "
            SELECT s.name, s.usn, a.status
            FROM attendance a
            JOIN student s ON a.student_id = s.student_id
            WHERE a.class = '$class' AND a.date = '$date'
        ");

        if (mysqli_num_rows($query) > 0) {
    ?>

    <table>
        <tr>
            <th>Student Name</th>
            <th>USN</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['usn']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <?php
        } else {
            echo "<p class='no-data'>No attendance found for selected date.</p>";
        }
    }
    ?>

    <a href="attendance.php" class="back-btn">← Back to Dashboard</a>

</div>

</body>
</html>
