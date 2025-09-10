<?php
include("connecton.php");
session_start();

if (isset($_GET['deleteid'])) {
    $User_ID = intval($_GET['deleteid']); // Ensure ID is an integer

    // Use prepared statements to prevent SQL injection
$SQL = "DELETE FROM `user` WHERE User_ID = ?";
    $stmt = $conn->prepare($SQL);
    $stmt->bind_param("i", $User_ID);    

    if ($stmt->execute()) {
        header('location:admin.php?message=deleted'); // 👈 change here
        exit();
    }
     else {
        die("Error: " . $conn->error);
    }
}

if (isset($_GET['message']) && $_GET['message'] === 'deleted') {
    echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
            Delete successful!
          </div>';
}

if (isset($_GET['message']) && $_GET['message'] === 'updated') {
    echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; border: 1px solid #c3e6cb; margin-bottom: 20px;">
        ✅ Update successful!
    </div>';
}
if (isset($_GET['message']) && $_GET['message'] === 'added') {
    echo '<div style="background-color: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; border: 1px solid #bee5eb; margin-bottom: 20px;">
        ✅ New member added successfully!
    </div>';
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Button styles */
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            display: inline-block;
            text-align: center;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-warning {
            background-color: #ffc107;
            color: black;
        }

        .btn a {
            color: white;
            text-decoration: none;
        }

        .btn:hover {
            opacity: 0.8;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: black;
            color: white;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
            overflow: hidden;
        }

        table, th, td {
            border: 2px solid red;
            text-align: left;
            padding: 10px;
        }

        th {
            background-color: red;
            color: white;
        }

        td {
            background-color: #333;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                width: 100%;
                padding: 10px;
            }
            
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <button class="btn btn-primary my-5"><a href="register.php" class="text-light">Add User</a></button>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">User_ID</th>
                <th scope="col">Username</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">User Type</th>
                <th scope="col">Gender</th>
                <th scope="col">Address</th>
                <th scope="col">DOB</th>
                <th scope="col">Trainer</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $SQL = "SELECT * FROM `user`";
            $stmt = $conn->prepare($SQL);
            $stmt->execute();
            $DBC = $stmt->get_result();

            if ($DBC->num_rows > 0) { 
                while ($DB = $DBC->fetch_assoc()) { 
                    echo "<tr>
                        <td>".$DB['User_ID']."</td>
                        <td>".$DB['Username']."</td>
                        <td>".$DB['First_Name']."</td>
                        <td>".$DB['Last_Name']."</td>
                        <td>".$DB['User_type']."</td>
                        <td>".$DB['Gender']."</td>
                        <td>".$DB['Address']."</td>
                        <td>".$DB['DOB']."</td>
                        <td>".$DB['Trainer']."</td>
                        <td>
                            <a href='update.php?UserID=".$DB['Username']."' class='btn btn-warning'>Update</a>
                            <a href='admin.php?deleteid=".$DB['User_ID']."' class='btn btn-danger'>Delete</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
