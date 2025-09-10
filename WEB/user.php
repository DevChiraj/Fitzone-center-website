<?php
include_once("connecton.php");

if (isset($_GET['UserID'])) {
    $userID = $_GET['UserID'];

    // Prepare the SQL statement with a placeholder for the UserID
    $sql = "SELECT * FROM user WHERE User_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userID); // "i" means the parameter is an integer
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>User not found.</div>";
        exit;
    }

    // Fetch class schedule
    $scheduleResult = $conn->query("SELECT * FROM class_schedule WHERE User_ID = '$userID' ORDER BY 
        FIELD(Class_Day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), Start_Time");

    // Prepare the SQL statement for fitness details with parameter binding
    $fitnessStmt = $conn->prepare("SELECT * FROM fitness_details WHERE User_ID = ? ORDER BY Last_Updated DESC LIMIT 1");
    $fitnessStmt->bind_param("i", $userID);
    $fitnessStmt->execute();
    $fitnessResult = $fitnessStmt->get_result();
    $fitness = $fitnessResult->fetch_assoc();
} else {
    echo "<div class='alert alert-warning'>No User_ID provided.</div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the fitness details from the form
    $height = $_POST['Height'];
    $weight = $_POST['Weight'];
    $bmi = $_POST['BMI'];
    $goal = $_POST['Goal'];
    $userID = $_POST['UserID'];

    // Insert fitness details into the database with prepared statement
    $insertSql = "INSERT INTO fitness_details (User_ID, Height_cm, Weight_kg, BMI, Goal, Last_Updated)
                  VALUES (?, ?, ?, ?, ?, NOW())";

    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("iidss", $userID, $height, $weight, $bmi, $goal);

    if ($insertStmt->execute()) {
        header("Location: user.php?UserID=$userID");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error saving fitness details. Please try again later.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            background-color: #1a1a1a;
            border: 1px solid #ff0000;
            animation: fadeIn 1.2s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.7);
        }
        .card-body {
            color: rgb(255, 255, 255);
        }
        .card-header {
            background-color: #b30000;
            border-bottom: 2px solid #ff3333;
            padding: 10px 15px;
        }
        .btn-primary {
            background-color: #ff0000;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }
        .btn-primary:hover, .btn-warning:hover {
            background-color: #cc0000;
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.6);
        }
        .btn-primary:active {
            transform: scale(1.1);
        }
        .table {
            background-color: #1e1e1e;
            border-radius: 8px;
            overflow: hidden;
        }
        .table thead {
            background-color: #990000;
            text-align: center;
        }
        .table tbody tr {
            transition: background-color 0.3s;
        }
        .table tbody tr:hover {
            background-color: #333;
        }
        .alert {
            color: #fff;
            background-color: #b30000;
            border-color: #ff0000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }
        .alert-info {
            background-color: #3366cc;
            border-color: #005b99;
        }
        .alert-warning {
            background-color: #f39c12;
            border-color: #e67e22;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <!-- User Profile -->
    <div class="card shadow-lg mb-4">
        <div class="card-header text-white">
            <h3 class="mb-0">👤 User Profile</h3>
        </div>
        <div class="card-body">
            <p><strong>User ID:</strong> <?= $user['User_ID'] ?></p>
            <p><strong>First Name:</strong> <?= $user['First_Name'] ?></p>
            <p><strong>Last Name:</strong> <?= $user['Last_Name'] ?></p>
            <p><strong>User Type:</strong> <?= $user['User_type'] ?></p>
            <p><strong>Package:</strong> <?= $user['Package'] ?></p>
            <p><strong>Gender:</strong> <?= $user['Gender'] ?></p>
            <p><strong>Address:</strong> <?= $user['Address'] ?></p>
            <p><strong>DOB:</strong> <?= $user['DOB'] ?></p>
            <p><strong>Trainer:</strong> <?= $user['Trainer'] ?></p>
            <p><strong>Username:</strong> <?= $user['Username'] ?></p>
            <a href="update.php?UserID=<?= $user['Username'] ?>" class="btn btn-warning mt-3">✏️ Update</a>
        </div>
    </div>

    <!-- Class Schedule -->
    <div class="card shadow-lg mb-4">
        <div class="card-header text-white">
            <h4 class="mb-0">📅 Class Schedule</h4>
        </div>
        <div class="card-body">
            <?php if ($scheduleResult->num_rows > 0): ?>
                <table class="table table-bordered table-striped shadow">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Class Name</th>
                            <th>Day</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1;
                        while ($row = $scheduleResult->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['Class_Name']) ?></td>
                                <td><?= $row['Class_Day'] ?></td>
                                <td><?= date("g:i A", strtotime($row['Start_Time'])) ?></td>
                                <td><?= date("g:i A", strtotime($row['End_Time'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No class schedule found for this user.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Fitness Details -->
    <div class="card shadow-lg mb-5">
        <div class="card-header text-white">
            <h4 class="mb-0">💪 Fitness Details</h4>
        </div>
        <div class="card-body">
            <?php if ($fitness): ?>
                <p><strong>Height:</strong> <?= $fitness['Height_cm'] ?> cm</p>
                <p><strong>Weight:</strong> <?= $fitness['Weight_kg'] ?> kg</p>
                <p><strong>BMI:</strong> <?= $fitness['BMI'] ?></p>
                <p><strong>Goal:</strong> <?= htmlspecialchars($fitness['Goal']) ?></p>
                <p><strong>Last Updated:</strong> <?= date("F d, Y h:i A", strtotime($fitness['Last_Updated'])) ?></p>
            <?php else: ?>
                <div class="alert alert-warning">No fitness data found for this user.</div>
                <a href="add_fitness.php?UserID=<?= $userID ?>" class="btn btn-primary">➕ Add Fitness Details</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="card shadow-lg mb-4">
        <div class="card-header text-white">
            <h3 class="mb-0">➕ Add Fitness Details</h3>
        </div>
        <div class="card-body">
            <form method="POST" action=" ">
                <div class="mb-3">
                    <label for="Height" class="form-label">Height (in cm)</label>
                    <input type="number" class="form-control" id="Height" name="Height" required>
                </div>
                <div class="mb-3">
                    <label for="Weight" class="form-label">Weight (in kg)</label>
                    <input type="number" class="form-control" id="Weight" name="Weight" required>
                </div>
                <div class="mb-3">
                    <label for="BMI" class="form-label">BMI</label>
                    <input type="number" step="0.1" class="form-control" id="BMI" name="BMI" required>
                    <input type="hidden" class="form-control" id="UserID" name="UserID" value="<?= $user['User_ID'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="Goal" class="form-label">Fitness Goal</label>
                    <textarea class="form-control" id="Goal" name="Goal" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save Fitness Details</button>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
