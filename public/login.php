<?php

// Database configuration
require_once("config.php");
session_start();

// Initialize error variable
$error_message = '';

// Check if login form has been submitted
if(isset($_POST['Submit'])) {
    // Sanitize input
    $username = trim($_POST['Username']);
    $password = trim($_POST['Password']);

    // Validate input is not empty
    if(empty($username) || empty($password)) {
        $error_message = 'Please enter both username and password';
    } else {
        try {
            // Create connection
            $conn = new mysqli($servername, $db_username, $db_password, $dbname);

            // Check connection
            if($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }

            // Prepare statement to prevent SQL injection
            $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Verify password
                if(password_verify($password, $user['password'])) {
                    // Success: Set session variables and redirect
                    $_SESSION['Username'] = $user['username'];
                    $_SESSION['User_ID'] = $user['id'];
                    $_SESSION['Active'] = true;

                    header("location:index.php");
                    exit;
                } else {
                    $error_message = 'Incorrect Username or Password';
                }
            } else {
                $error_message = 'Incorrect Username or Password';
            }

            $stmt->close();
            $conn->close();

        } catch(Exception $e) {
            $error_message = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../css/signin.css">
    <link rel="stylesheet" type="text/css" href="../css/stylesheet.css">
    <title>Sign in</title>
</head>
<body>
<form action="" method="post" class="form-signin">
    <h2>Please Sign In (DB)</h2>

    <?php if(!empty($error_message)) { ?>
        <p style="color:red;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php } ?>

    <label for="inputUsername"></label>
    <input name="Username" type="text" id="inputUsername"
           class="form-control" placeholder="Username" required autofocus>

    <label for="inputPassword"></label>
    <input name="Password" type="password" id="inputPassword"
           class="form-control" placeholder="Password" required>

    <div class="checkbox">
        <label><input type="checkbox"> Remember me</label>
    </div>

    <button type="submit" name="Submit" value="Login" class="button">Sign in</button>

    <p style="text-align: center; margin-top: 15px;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</form>
</body>
</html>