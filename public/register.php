<?php

// Database configuration
require_once("config.php");
session_start();

// Initialize variables
$errors = [];
$success = '';

// Process form submission
if(isset($_POST['Submit'])) {
    // Get form data and sanitize
    $username = trim($_POST['Username']);
    $password = trim($_POST['Password']);
    $confirm_password = trim($_POST['Confirm_Password']);

    // Server-side validation
    if(empty($username)) {
        $errors[] = "Username is required";
    } elseif(strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    } elseif(!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        $errors[] = "Username can only contain letters, numbers, and underscores";
    }

    if(empty($password)) {
        $errors[] = "Password is required";
    } elseif(strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if(empty($confirm_password)) {
        $errors[] = "Please confirm your password";
    } elseif($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // If no errors, save to database
    if(empty($errors)) {
        try {
            // Create connection
            $conn = new mysqli($servername, $db_username, $db_password, $dbname);

            // Check connection
            if($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }

            // Check if username already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0) {
                $errors[] = "Username already exists";
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $hashed_password);

                if($stmt->execute()) {
                    $success = "Registration successful! You can now <a href='login.php'>login</a>.";
                } else {
                    $errors[] = "Error: " . $stmt->error;
                }
            }

            $stmt->close();
            $conn->close();

        } catch(Exception $e) {
            $errors[] = "Database error: " . $e->getMessage();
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
    <title>Register</title>

    <script>
        // Client-side validation
        function validateForm() {
            var username = document.forms["Register_Form"]["Username"].value;
            var password = document.forms["Register_Form"]["Password"].value;
            var confirm = document.forms["Register_Form"]["Confirm_Password"].value;
            var errors = [];

            // Username validation
            if(username == "") {
                errors.push("Username is required");
            } else if(username.length < 3) {
                errors.push("Username must be at least 3 characters");
            } else if(!/^[a-zA-Z0-9_]+$/.test(username)) {
                errors.push("Username can only contain letters, numbers, and underscores");
            }

            // Password validation
            if(password == "") {
                errors.push("Password is required");
            } else if(password.length < 6) {
                errors.push("Password must be at least 6 characters");
            }

            // Confirm password
            if(confirm == "") {
                errors.push("Please confirm your password");
            } else if(password !== confirm) {
                errors.push("Passwords do not match");
            }

            // Display errors or submit
            if(errors.length > 0) {
                alert(errors.join("\n"));
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<form action="" method="post" name="Register_Form" class="form-signin" onsubmit="return validateForm()">
    <h2>Register New Account (DB)</h2>

    <?php if(!empty($errors)) { ?>
        <div style="color:red; margin-bottom: 15px;">
            <?php foreach($errors as $error) {
                echo "<p>" . htmlspecialchars($error) . "</p>";
            } ?>
        </div>
    <?php } ?>

    <?php if(!empty($success)) { ?>
        <div style="color:green; margin-bottom: 15px; padding: 10px; background-color: #d4edda; border: 1px solid #c3e6cb;">
            <p><?php echo $success; ?></p>
        </div>
    <?php } ?>

    <label for="inputUsername"></label>
    <input name="Username" type="text" id="inputUsername" class="form-control" placeholder="Username" required>

    <label for="inputPassword"></label>
    <input name="Password" type="password" id="inputPassword" class="form-control" placeholder="Password" required>

    <label for="inputConfirmPassword"></label>
    <input name="Confirm_Password" type="password" id="inputConfirmPassword" class="form-control" placeholder="Confirm Password" required>

    <button type="submit" name="Submit" value="Register" class="button">Register</button>

    <p style="text-align: center; margin-top: 15px;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</form>
</body>
</html>