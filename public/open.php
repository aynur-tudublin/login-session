<?php
session_start();
// No authentication needed as I want this page to be open for public
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../css/stylesheet.css">
    <title>Public page</title>
</head>

<body>
<div class="container">
    <div class="header clearfix">
        <nav>
            <ul>
                <li><a href="open.php">Public Home</a></li>
                <?php if(isset($_SESSION['Active']) && $_SESSION['Active'] == true) { ?>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contacts.php">Contact</a></li>
                <?php } else { ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php } ?>
            </ul>
        </nav>
        <h3 class="text-muted">PHP Login exercise - Public page</h3>
    </div>

    <div class="mainarea">
        <h1>Welcome to Our Public Page</h1>
        <p class="lead">This page is accessible to everyone, no login required!</p>

        <?php if(isset($_SESSION['Active']) && $_SESSION['Active'] == true) { ?>
            <p>You are currently logged in as: <strong><?php echo $_SESSION['Username']; ?></strong></p>
            <form action="index.php" method="get" style="display: inline;">
                <button type="submit" class="button">Go to Members Area</button>
            </form>
        <?php } else { ?>
            <p>Please login or register to access members-only content.</p>
            <form action="login.php" method="get" style="display: inline;">
                <button type="submit" class="button">Login</button>
            </form>
            <form action="register.php" method="get" style="display: inline;">
                <button type="submit" class="button">Register</button>
            </form>
        <?php } ?>
    </div>

    <div class="row marketing">
        <div>
            <h4>About This Website</h4>
            <p>This is a demonstration of session-based authentication in PHP. Some pages require login (Home, About, Contact), while others (like this one) are publicly accessible to everyone. You can create an account by registering, and then use those credentials to login and access the protected pages.</p>
        </div>

    </div>

    </main>
    <footer class="site-footer">
        <div class="container">
            <p>Built with PHP</p>
        </div>
    </footer>
</body>
</html>