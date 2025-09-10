<?php
include_once("connecton.php");

$msg = ""; // Message variable

if (isset($_GET['UserID'])) {
    $UsernameParam = $_GET['UserID'];

    // Fetch existing user data using Username
    $SQL = "SELECT * FROM `user` WHERE Username=?";
    $stmt = $conn->prepare($SQL);
    $stmt->bind_param("s", $UsernameParam);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $DB = $result->fetch_assoc();
        $User_ID = $DB['User_ID']; // Get actual User_ID for update
    } else {
        echo "User not found!";
        exit();
    }
} else {
    echo "Invalid Request!";
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $First_Name = $_POST['First_Name'];
    $Last_Name = $_POST['Last_Name'];
    $User_type = $_POST['User_type'];
    $Package = $_POST['Package'];
    $Gender = $_POST['Gender'];
    $Address = $_POST['Address'];
    $DOB = $_POST['DOB'];
    $Trainer = isset($_POST['Trainer']) ? implode(", ", $_POST['Trainer']) : '';
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];
    $Re_password = $_POST['Re_password'];

    if ($Password !== $Re_password) {
        $msg = "❌ Passwords do not match!";
    } else {
        $UpdateSQL = "UPDATE `user` SET First_Name=?, Last_Name=?, User_type=?, Package=?, Gender=?, Address=?, DOB=?, Trainer=?, Username=?, Password=?, Re_password=? WHERE User_ID=?";
        $stmt = $conn->prepare($UpdateSQL);
        $stmt->bind_param("sssssssssssi", $First_Name, $Last_Name, $User_type, $Package, $Gender, $Address, $DOB, $Trainer, $Username, $Password, $Re_password, $User_ID);

        if ($stmt->execute()) {
            header('Location: admin.php?message=updated');
            exit();
        } else {
            $msg = "❌ Update failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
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
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center;">Update User</h1>
    <form id="form" action="" method="post">
        <fieldset>
            <legend>Personal Information</legend>
            <?php if (!empty($msg)): ?>
                <p class="error"><?= $msg ?></p>
            <?php endif; ?>

            <label>First Name</label>
            <input type="text" name="First_Name" value="<?= htmlspecialchars($DB['First_Name']); ?>" required><br>

            <label>Last Name</label>
            <input type="text" name="Last_Name" value="<?= htmlspecialchars($DB['Last_Name']); ?>" required><br>

            <label>User Type</label>
            <select name="User_type" required>
                <option value="user" <?= ($DB['User_type'] == 'user') ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?= ($DB['User_type'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select><br>

            <label>Package</label>
            <select name="Package" required>
                <option value="Premium" <?= ($DB['Package'] == 'Premium') ? 'selected' : ''; ?>>Premium</option>
                <option value="Basic" <?= ($DB['Package'] == 'Basic') ? 'selected' : ''; ?>>Basic</option>
                <option value="Pro" <?= ($DB['Package'] == 'Pro') ? 'selected' : ''; ?>>Pro</option>
            </select><br>

            <label>Gender</label><br>
            <input type="radio" name="Gender" value="Male" <?= ($DB['Gender'] == 'Male') ? 'checked' : ''; ?>> Male
            <input type="radio" name="Gender" value="Female" <?= ($DB['Gender'] == 'Female') ? 'checked' : ''; ?>> Female <br><br>

            <label>Address</label>
            <textarea name="Address" rows="5" required><?= htmlspecialchars($DB['Address']); ?></textarea><br>

            <label>Date of Birth</label>
            <input type="date" name="DOB" value="<?= htmlspecialchars($DB['DOB']); ?>" required><br>

            <label>Select Your Trainer</label><br>
            <input type="checkbox" name="Trainer[]" value="Ashok Vijaykumar" <?= (strpos($DB['Trainer'], 'Ashok Vijaykumar') !== false) ? 'checked' : ''; ?>> Ashok Vijaykumar<br>
            <input type="checkbox" name="Trainer[]" value="Mahumood Infaz" <?= (strpos($DB['Trainer'], 'Mahumood Infaz') !== false) ? 'checked' : ''; ?>> Mahumood Infaz<br>
            <input type="checkbox" name="Trainer[]" value="Shaqir Nawfer" <?= (strpos($DB['Trainer'], 'Shaqir Nawfer') !== false) ? 'checked' : ''; ?>> Shaqir Nawfer<br><br>

            <label>Username</label>
            <input type="text" name="Username" value="<?= htmlspecialchars($DB['Username']); ?>" required><br>

            <label>Password</label>
            <input type="password" name="Password" value="<?= htmlspecialchars($DB['Password']); ?>" required><br>

            <label>Re-enter Password</label>
            <input type="password" name="Re_password" value="<?= htmlspecialchars($DB['Re_password']); ?>" required><br>

            <input type="submit" name="Update" value="Update">
        </fieldset>
    </form>
</body>
</html>
