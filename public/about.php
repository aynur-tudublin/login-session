<?php require_once '../template/header.php';?>

<body>
<div class="container">
    <div class="header clearfix">
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contacts.php">Contact</a></li>
            </ul>
        </nav>
        <h3 class="text-muted">PHP Login exercise - About page</h3>
    </div>

    <h1>About - Logged in as: <?php echo $_SESSION['Username']; ?></h1>
    <p class="lead">This is the logout button.</p>

    <form action="logout.php" method="post" name="Logout_Form" class="form-signin">
        <button name="Submit" value="Logout" class="button" type="submit">Log out</button>
    </form>
    <div class="row marketing">
        <div>
            <h4>About page</h4>
            <p>Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. Some content goes here. </p>

        </div>

        <?php require_once '../template/footer.php';?>
