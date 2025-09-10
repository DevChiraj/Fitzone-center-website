<?php
include_once("connecton.php");

// Handle delete request
if (isset($_GET['delete_id'])) {
    $deleteID = $_GET['delete_id'];
    $deleteSql = "DELETE FROM class_schedule WHERE Schedule_ID = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $deleteID);
    $deleteStmt->execute();
}

// Form submission handler
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userID = $_POST['User_ID'];
    $className = $_POST['Class_Name'];
    $classDay = $_POST['Class_Day'];
    $startTime = $_POST['Start_Time'];
    $endTime = $_POST['End_Time'];

    $insertSql = "INSERT INTO class_schedule (User_ID, Class_Name, Class_Day, Start_Time, End_Time) 
                  VALUES (?, ?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("issss", $userID, $className, $classDay, $startTime, $endTime);

    if ($insertStmt->execute()) {
        $success = true;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Table & Class Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #111;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }

        table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
            background-color: #222;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ff0000;
            text-align: left;
            color: white;
        }

        thead {
            background-color: #ff0000;
            color: white;
        }

        .form-table td {
            padding: 10px;
        }

        .form-control {
            width: 100%;
            padding: 8px;
            background-color: #333;
            color: white;
            border: 1px solid #ff0000;
        }

        .form-control:focus {
            background-color: #444;
            border-color: #fff;
            outline: none;
        }

        .btn-primary {
            background-color: #ff0000;
            border: none;
            padding: 10px 20px;
            color: white;
        }

        .btn-primary:hover {
            background-color: #cc0000;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            padding: 5px 10px;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .alert {
            padding: 15px;
            margin: 20px 0;
            font-size: 16px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #28a745;
            color: #fff;
        }

        .alert-danger {
            background-color: #dc3545;
            color: #fff;
        }

        .btn a {
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">Class schedule added successfully!</div>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger">Error adding class schedule. Please try again later.</div>
    <?php endif; ?>

    <div class="mb-4">
        <button class="btn btn-primary">
            <a href="register.php">➕ Add User</a>
        </button>
    </div>

    <!-- User Table -->
    <h3>User List</h3>
    <table>
        <thead>
            <tr>
                <th>User_ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>User Type</th>
                <th>Gender</th>
                <th>Address</th>
                <th>DOB</th>
                <th>Trainer</th>
                <th>Username</th>
                
            </tr>
        </thead>
        <tbody>
            <?php
            $SQL = "SELECT * FROM `user` Where`User_type`='user'";
            $stmt = $conn->prepare($SQL);
            
            $stmt->execute();
            $result1 = $stmt->get_result();

            if ($result1 && $result1->num_rows > 0) {
                while ($row = $result1->fetch_assoc()) {
                    echo '<tr>
                        <td>' . htmlspecialchars($row['User_ID']) . '</td>
                        <td>' . htmlspecialchars($row['First_Name']) . '</td>
                        <td>' . htmlspecialchars($row['Last_Name']) . '</td>
                        <td>' . htmlspecialchars($row['User_type']) . '</td>
                        <td>' . htmlspecialchars($row['Gender']) . '</td>
                        <td>' . htmlspecialchars($row['Address']) . '</td>
                        <td>' . htmlspecialchars($row['DOB']) . '</td>
                        <td>' . htmlspecialchars($row['Trainer']) . '</td>
                        <td>' . htmlspecialchars($row['Username']) . '</td>
                        
                    </tr>';
                }
            } else {
                echo '<tr><td colspan="11">No users found</td></tr>';
            }
            ?>
        </tbody>
    </table>

    <!-- Add Class Schedule Form -->
    <h3>Add Class Schedule</h3>
    <form method="POST" action="">
        <table class="form-table">
            <tr>
                <td><label for="User_ID">User ID</label></td>
                <td>
                    <select name="User_ID" class="form-control" required>
                        <option value="">Select User</option>
                        <?php
                        $userSQL = "SELECT User_ID, First_Name, User_type FROM user WHERE User_type NOT IN ('management', 'Admin')";
                        $userResult = $conn->query($userSQL);

                        if ($userResult && $userResult->num_rows > 0) {
                            while ($user = $userResult->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($user['User_ID']) . '">'
                                    . htmlspecialchars($user['User_ID']) . ' - ' . htmlspecialchars($user['First_Name']) .
                                '</option>';
                            }
                        } else {
                            echo '<option disabled>No eligible users found</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="Class_Name">Class Name</label></td>
                <td><input type="text" name="Class_Name" class="form-control" required></td>
            </tr>
            <tr>
                <td><label for="Class_Day">Class Day</label></td>
                <td>
                    <select name="Class_Day" class="form-control" required>
                        <option value="">Select</option>
                        <option>Monday</option>
                        <option>Tuesday</option>
                        <option>Wednesday</option>
                        <option>Thursday</option>
                        <option>Friday</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="Start_Time">Start Time</label></td>
                <td><input type="time" name="Start_Time" class="form-control" required></td>
            </tr>
            <tr>
                <td><label for="End_Time">End Time</label></td>
                <td><input type="time" name="End_Time" class="form-control" required></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit" class="btn btn-primary">Add Schedule</button></td>
            </tr>
        </table>
    </form>

    <!-- Class Schedule Table -->
    <h3 class="mt-5">Class Schedule List</h3>
    <table>
        <thead>
            <tr>
                <th>Schedule ID</th>
                <th>User ID</th>
                <th>Class Name</th>
                <th>Class Day</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sqlSchedule = "SELECT * FROM class_schedule";
            $result = $conn->query($sqlSchedule);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>
                        <td>' . htmlspecialchars($row['Schedule_ID']) . '</td>
                        <td>' . htmlspecialchars($row['User_ID']) . '</td>
                        <td>' . htmlspecialchars($row['Class_Name']) . '</td>
                        <td>' . htmlspecialchars($row['Class_Day']) . '</td>
                        <td>' . htmlspecialchars($row['Start_Time']) . '</td>
                        <td>' . htmlspecialchars($row['End_Time']) . '</td>
                        <td>
                            <a href="?delete_id=' . $row['Schedule_ID'] . '" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm(\'Are you sure you want to Cansel this schedule?\')">
                               Cansel
                            </a>
                        </td>
                    </tr>';
                }
            } else {
                echo '<tr><td colspan="7">No class schedules found.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
