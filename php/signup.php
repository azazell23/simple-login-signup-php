<?php
    session_start();
    // assigning every variables that will be shown when page gets into GET request
    $error_message = $_SESSION["error_message"] ?? '';
    $success_message = $_SESSION["success_message"] ?? '';
    $username = $_SESSION["username"] ?? '';

    // resets the session, preventing data/error message persists even after page refreshes
    unset($_SESSION["error_message"], $_SESSION["success_message"], $_SESSION["username"]);

    // responding to the post request
    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        // responding to the client clicking the signup button
        if (isset($_POST["signup_button"]))
        {
            $username = $_POST["username"];
            $password = $_POST["password"];
            $conf_pass = $_POST["password_confirm"];

            $unknown_err; // debugging purposes

            // preventing any blank field inserted
            if (empty($username) || empty($password) || empty($conf_pass))
            {
                $_SESSION["error_message"] = "There is a blank field.";
            }
            // preventing user inputs punctuations into username field
            else if (hasPunctuation($username))
            {
                $_SESSION["error_message"] = "Username mustn't have special characters.";
            }
            // checks if password and password confirmation match
            else if ($password != $conf_pass)
            {
                $_SESSION["error_message"] = "Passwords do not match.";
            }
            else
            {
                try{
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    include("database.php");

                    $sql = "
                        insert into users(username, password)
                        values
                        ('{$username}', '{$hash}');
                    ";

                    // inserts the form data to database
                    mysqli_query($conn, $sql);
                    mysqli_close($conn);
                    $_SESSION["success_message"] = "Your account is successfully registered.";
                }
                // handling errors in the database insertion
                catch (mysqli_sql_exception $e)
                {
                    if ($e -> getCode() == 1062) // 1062 is error for duplicate in a unique column
                    {
                        $_SESSION["error_message"] = "Username was already taken.";
                    }
                    else
                    {
                        $_SESSION["error_message"] = "Unknown error occured.";
                        $unknown_err = $e; // debugging purposes, error wouldn't be showed to clients
                    }
                }
            }
            // if error occured, save username for the next session so client doesn't have to write down
            // username again
            if (isset($_SESSION["error_message"]))
            {
                $_SESSION["username"] = $username;
                header("Location: {$_SERVER['PHP_SELF']}");
                exit();
            }
            // if success happened, redirects and load the main html, request_method == post will not be triggered
            // in resulting of just rendering the html and running the javascript's script
            else if (isset($_SESSION["success_message"]))
            {
                header("Location: {$_SERVER['PHP_SELF']}");
                exit();
            }
        }
    }

    function hasPunctuation($string)
    {
        // A string containing common punctuation characters
        $punctuation = '!"#$%&\'()*+,-./:;<=>?@[\\]^_`{|}~';
        
        // Split the input string into an array of characters
        $chars = str_split($string);
        
        // Loop through each character
        foreach ($chars as $char) 
        {
            // Check if the character exists in our punctuation string
            if (strpos($punctuation, $char) !== false) 
            {
                return true; // Found a punctuation mark
            }
        }
        return false; // No punctuation found
    }

    // includes the main html view
    include("../view/signup-view.php")
?>