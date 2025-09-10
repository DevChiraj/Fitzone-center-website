<?php
include("connecton.php"); 

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];

    $select1 = "SELECT * FROM `user` WHERE Username = ?";
    $stmt = $conn->prepare($select1);
    $stmt->bind_param("s", $Username);
    $stmt->execute();
    $result = $stmt->get_result();
    $DB = $result->fetch_assoc();

    if ($DB && $DB['Password'] === $Password) {
        // Login success
        if ($DB['User_type'] == 'user') {
            header('Location: user.php?UserID=' . urlencode($DB['User_ID']));
            exit;
        } elseif ($DB['User_type'] == 'admin') {
            header('Location: admin.php');
            exit;
        } elseif ($DB['User_type'] == 'management') {
            header('Location: management.php');
            exit;
        }
    } else {
        // Invalid login
        $msg = "Username or Password Incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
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
            margin-top: 50px;
        }

        input {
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
            text-align: center;
            margin-bottom: 15px;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
        }

        a {
            color: skyblue;
        }
    </style>
</head>
<body>

    <h1>Login Form</h1>

    <form id="form" action="" method="post">
        <fieldset>
            <legend>Login</legend>

            <?php if (!empty($msg)): ?>
                <div class="error">⚠️ <?= $msg ?></div>
            <?php endif; ?>

            <label>Username</label>
            <input type="text" name="Username" placeholder="Enter Your Username" required><br><br>

            <label>Password</label>
            <input type="password" name="Password" placeholder="Enter Your Password" required><br><br>

            <input type="submit" value="Login">
            <p>Don't have an account? <a href="register.php">Register Now</a></p>
        </fieldset>
    </form>

</body>
</html>
