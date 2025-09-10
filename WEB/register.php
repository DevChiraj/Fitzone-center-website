<?php
include_once("connecton.php");

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $First_Name = $_POST['First_Name'] ?? '';  
    $Last_Name = $_POST['Last_Name'] ?? '';  
    $User_type = $_POST['User_type'] ?? '';
    $Package = $_POST ['Package'] ?? '';
    $Gender = $_POST['Gender'] ?? '';  
    $Address = $_POST['Address'] ?? '';  
    $DOB = $_POST['DOB'] ?? '';  
    $Username = $_POST['Username'] ?? '';  
    $Password = $_POST['Password'] ?? '';  
    $Re_password = $_POST['Re_password'] ?? '';  

    // Check if trainers are selected
    $Trainer = isset($_POST['Trainer']) ? implode(", ", $_POST['Trainer']) : '';

    // Validate required fields
    if (empty($First_Name) || empty($Last_Name) || empty($User_type) || empty($Package) || empty($Gender) || empty($Address) || empty($DOB) || empty($Username) || empty($Password) || empty($Re_password)) {
        $msg = "All fields are required!";
    } elseif ($Password !== $Re_password) {
        $msg = "Passwords do not match!";
    } else {
        // Check if username already exists
        $select1 = "SELECT * FROM `user` WHERE Username=?";
        $stmt = $conn->prepare($select1);
        $stmt->bind_param("s", $Username);
        $stmt->execute();
        $result1 = $stmt->get_result();

        if ($result1->num_rows > 0) {
            $msg = "User already exists!";
        } else {
            // Insert user data into database
            $insert1 = "INSERT INTO `user` (First_Name, Last_Name, User_type, Package, Gender, Address, DOB, Trainer, Username, Password, Re_password) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert1);
            $stmt->bind_param("sssssssssss", $First_Name, $Last_Name, $User_type, $Package, $Gender, $Address, $DOB, $Trainer, $Username, $Password, $Re_password);
            $stmt->execute();

            // Redirect to login page
            header('Location: login.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        #form {
            background-color: black;
            width: 50%;
            padding: 20px;
            color: white;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
            margin: auto;
        }
        input[type="text"], input[type="password"], input[type="date"], select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 2px solid red;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: red;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: darkred;
        }
        .error {
            color: yellow;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center;">Register Form</h1>
    <form id="form" action="" method="post">
        <fieldset>
            <legend>Personal Information</legend>
            <p class="error"><?= $msg ?></p>

            <label>First Name</label>
            <input type="text" name="First_Name" placeholder="Enter Your First Name" required><br>

            <label>Last Name</label>
            <input type="text" name="Last_Name" placeholder="Enter Your Last Name" required><br>

            <label>User Type</label>
            <select name="User_type" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select><br>

            <label>Select Package</label><br>
            <input type="radio" name="Package" value="BASIC" required> BASIC <br>
            <input type="radio" name="Package" value="PRO" required> PRO <br>
            <input type="radio" name="Package" value="PREMIUM"> PREMIUM<br><br>

            <label>Select Gender</label><br>
            <input type="radio" name="Gender" value="Male" required> Male
            <input type="radio" name="Gender" value="Female"> Female<br><br>

            <label>Address</label>
            <textarea name="Address" rows="5" placeholder="Enter Your Address" required></textarea><br>

            <label>Date of Birth</label>
            <input type="date" name="DOB" required><br>

            <label>Select Your Trainer</label><br>
            <input type="checkbox" name="Trainer[]" value="Ashok Vijaykumar"> Ashok Vijaykumar<br>
            <input type="checkbox" name="Trainer[]" value="Mahumood Infaz"> Mahumood Infaz<br>
            <input type="checkbox" name="Trainer[]" value="Shaqir Nawfer"> Shaqir Nawfer<br><br>

            <label>Username</label>
            <input type="text" name="Username" placeholder="Enter Your Username" required><br>

            <label>Password</label>
            <input type="password" name="Password" placeholder="Enter Your Password" required><br>

            <label>Re-enter Password</label>
            <input type="password" name="Re_password" placeholder="Re-enter Your Password" required><br>

            <input type="submit" name="Register" value="Register">
            <p style="text-align: center;">Already have an account? <a href="login.php">Login Now</a></p>
        </fieldset>
    </form>
</body>
</html>
