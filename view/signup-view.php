<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Soal | Sign Up</title>
</head>
<body>
    <div class="login_box">
        <h1>Sign Up</h1>

        <!-- Main sign up box -->
        <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="POST" autocomplete="off">
            <label for="username">Username</label> <br>
            <input type="text" name="username" value=<?php echo htmlspecialchars($username) ?>> <br>
            <label for="password">Password</label> <br>
            <input type="password" name="password"> <br>
            <label for="password">Confirm Password</label> <br>
            <input type="password" name="password_confirm"> <br>
            <button name="signup_button">Sign Up</button> <br>

            <!-- Displaying error messages below -->
            <?php if (!empty($error_message)): ?>
                <p> <?php echo htmlspecialchars($error_message); ?> </p>
            <?php endif; ?>

            <!-- Displaying success message below -->
            <?php if (!empty($success_message)): ?>
                <p>
                    <?php 
                        echo htmlspecialchars($success_message) . "<br>";
                        echo htmlspecialchars("Redirecting you to the login page...");
                    ?>
                </p>
                <!-- Redirecting to the login page after 2 seconds delay -->
                <script>
                    setTimeout(function() {
                        window.location.href = "login.php";
                    }, 2000);
                </script>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>