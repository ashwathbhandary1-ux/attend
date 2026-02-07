<?php
require_once "../db_connect.php";
$classes = mysqli_query($conn, "SELECT * FROM classes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty Dashboard – Attendance</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        /* ===== TOP BAR ===== */
        .topbar {
            background: #2c3e50;
            padding: 12px 20px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .topbar a button {
            background: #e74c3c;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* ===== BUTTON GROUP ===== */
        .actions {
            margin-bottom: 20px;
        }

        .actions a button {
            background: #3498db;
            border: none;
            color: white;
            padding: 8px 14px;
            margin-right: 8px;
            border-radius: 4px;
            cursor: pointer;
        }

        .actions a button:hover {
            background: #2980b9;
        }

        /* ===== FORM ===== */
        label {
            font-weight: bold;
        }

        select, button {
            padding: 6px 10px;
            margin-left: 6px;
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
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        table tr:hover {
            background: #f2f2f2;
        }

        .submit-btn {
            margin-top: 20px;
            background: #27ae60;
            border: none;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #1e8449;
        }
    </style>
</head>

<body>

<!-- ===== TOP BAR ===== -->
<div class="topbar">
    <h2>Faculty Attendance Panel  - GFGC SNR   </h2>
    <a href="../logout.php"><button>Logout</button></a>
</div>

<!-- ===== MAIN CONTAINER ===== -->
<div class="container">

    <!-- ACTION BUTTONS -->
    <div class="actions">
        <a href="attendance_history.php"><button>Attendance History</button></a>
        <a href="monthly_report.php"><button>Monthly Report</button></a>
        <a href="attendance_percentage.php"><button>Attendance Percentage</button></a>
    </div>

    <h3>Mark Attendance</h3>

    <!-- CLASS SELECTION -->
    <form method="post">
        <label>Select Class:</label>
        <select name="class" required>
            <option value="">-- Select Class --</option>
            <?php while ($c = mysqli_fetch_assoc($classes)) { ?>
                <option value="<?= $c['class_name'] ?>"
                    <?php if (isset($_POST['class']) && $_POST['class'] == $c['class_name']) echo "selected"; ?>>
                    <?= $c['class_name'] ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">Load Students</button>
    </form>

    <!-- STUDENT TABLE -->
    <?php
    if (isset($_POST['class'])) {
        $class = $_POST['class'];
        $students = mysqli_query($conn, "SELECT * FROM student WHERE class='$class'");
    ?>

    <form method="post" action="save_attendance.php">
        <input type="hidden" name="class" value="<?= $class ?>">

        <table>
            <tr>
                <th>Student Name</th>
                <th>USN</th>
                <th>Status</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($students)) { ?>
            <tr>
                <td><?= $row['name']; ?></td>
                <td><?= $row['usn']; ?></td>
                <td>
                    <select name="status[<?= $row['student_id']; ?>]">
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                    </select>
                </td>
            </tr>
            <?php } ?>
        </table>

        <button type="submit" class="submit-btn">Submit Attendance</button>
    </form>

    <?php } ?>

</div>

</body>
</html>
