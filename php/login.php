<?php 
    session_start();
    if ($_SERVER["REQUEST_METHOD"] = "POST")
    {
        if (isset($_POST["login_button"]))
        {
            $username = $_POST["username"];
            $password = $_POST["password"];
            include("database.php");

            $query = "
                select 1 from users
                where 
                '{$username}' == username
                and
                {};
            ";

            $exists = mysqli_query($conn, $sql);

            if (!empty($exists))
            {
                header("Location: menu.php");
                exit();
            }
        }
        else if (isset($_POST["signup_button"]))
        {
            header("Location: signup.php");
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Soal | Login</title>
</head>
<body>
    <div class="login_box">
        <h1>Login</h1>
        <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="POST">
            <label for="username">Username</label> <br>
            <input type="text" name="username"> <br>
            <label for="password">Password</label> <br>
            <input type="password" name="password">
            <button type="button" id="show_pw">show</button> <br>
            <a href="">Forgot password?</a> <br>
            <button name="login_button">Login</button>
            <p>Don't have account?</p>
            <button name="signup_button">Sign Up</button>
        </form>
    </div>
</body>
</html>
