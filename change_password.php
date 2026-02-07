<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.html");
    exit;
}

$student_id = $_SESSION['student_id'];
$message = "";
$msg_color = "";

if (isset($_POST['change'])) {

    $old     = $_POST['old_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Fetch current password (hashed)
    $check = mysqli_query($conn,
        "SELECT password FROM student WHERE student_id='$student_id'"
    );
    $row = mysqli_fetch_assoc($check);

    if (!password_verify($old, $row['password'])) {
        $message = "Old password is incorrect";
        $msg_color = "red";
    }
    elseif ($new !== $confirm) {
        $message = "New passwords do not match";
        $msg_color = "red";
    }
    elseif (strlen($new) < 6) {
        $message = "Password must be at least 6 characters";
        $msg_color = "red";
    }
    else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn,
            "UPDATE student SET password='$hashed' WHERE student_id='$student_id'"
        );

        $message = "Password changed successfully";
        $msg_color = "green";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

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
            width: 360px;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        label {
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }

        .message {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
            color: <?= $msg_color ?>;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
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
    <h2>Change Password</h2>

    <form method="POST">
        <label>Old Password</label>
        <input type="password" name="old_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="change">Update Password</button>
    </form>

    <?php if ($message != "") { ?>
        <div class="message"><?= $message ?></div>
    <?php } ?>

    <a href="dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>
