<?php
    // http://localhost/chirper/chirper/login.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // connect to the database using master account
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die("Couldn't connect to the database; please try again later. (login)");

    // tab name
    echo<<<_END
    <head><title>Chirper Login</title></head>
    _END;

    // JavaScript validation called in login_html()
    echo<<<_END
    <body>
        <script>

            // validate email and password
            function validate(form)
            {
                // gather error messages
                fail = validateEmail(form.email.value)
                fail += validatePassword(form.password.value)

                // if no errors
                if (fail == "")
                {
                    // allow form to be submitted by returning true
                    return true
                }
                else
                {
                    // open popup / alert box to display errors
                    alert(fail)

                    // prevent form from being submitted by returning false
                    return false
                }
            }

            // checks if email input is valid
            //      format: zzz@zzz.zzz or zzz.zzz@zzz.zzz -- local@domain.ending
            //
            //      if valid, return empty string
            //      if invalid, return error message
            function validateEmail(field)
            {
                if ( field == "" )
                {
                    return "No email was entered. "
                }
                else if ( !((field.indexOf(".") > 0) && (field.indexOf("@") > 0)) 
                            || /[^a-zA-Z0-9.@_-]/.test(field) )
                {
                    return "Invalid email address. "
                }
                else
                {
                    return ""
                }
            }

            // checks if password is valid
            //      must be longer than 5 characters long
            //      must have upper and lower case letters, at least 1 number
            //      must have special characters
            //
            //      if valid, return empty string
            //      if invalid, return error message
            function validatePassword(field)
            {
                const noWhiteSpace = field.replace(/\s+/g, '')
                if ( field == "" )
                {
                    // if field is empty
                    return "No password was entered. "
                }
                else if ( /\s/.test(field) )
                {
                    // if password contains any whitespace
                    return "Password must not contain spaces. "
                }
                else if ( field.length < 5 )
                {
                    // if field length is less than 5 characters
                    return "Password must be at least 5 characters long. "
                }
                else if ( !/[a-z]/.test(field) )
                {
                    // if field does not contain lowercase letter
                    return "Password must contain a lowercase letter. "
                }
                else if ( !/[A-Z]/.test(field) )
                {
                    // if field does not contain uppercase letter
                    return "Password must contain an uppercase letter. "
                }
                else if ( !/[0-9]/.test(field) )
                {
                    // if field does not contain a number
                    return "Password must contain a number. "
                }
                else
                {
                    return ""
                }
            }

            // document.location.href = "home.php"
        </script>
    </body>
    _END;

    // display the login form
    login_html();

    if (isset($_POST["login"]))
    {
        if (isset($_POST["email"]) && isset($_POST["password"]) && $_POST["email"] != "" && $_POST["password"] != "")
        {
            authenticate_user($conn);
        }
        else
        {
            input_error("No empty password allowed. (login)");
        }
    }

    // html for login: email, password
    function login_html()
    {
        echo "LOGIN PAGE<br>";
        echo<<<_END
        <!-- onsubmit="return validate(this)" - calls JavaScript function -->
        <!-- checks if form's user input is valid or not -->
        <form method="post" action="login.php" onsubmit="return validate(this)" enctype="multipart/form-data">
            Email: <input required type="email" name="email" maxlength="64">
            </br>
            Password: <input required type="password" name="password" maxlength="64">
            </br>
            <input type="hidden" name="login" value="login">
            <input type="submit" value="Submit">
        </form>
        <form method="post" action="signup.php" enctype="multipart/form-data">
            <input type="submit" value="Click Here to Sign Up">
        </form>
        _END;
    }

    // checks user input vs credentials in database
    function authenticate_user($conn)
    {
        // grab email input
        $email = filter_var(sanitize($conn, "email"), FILTER_SANITIZE_EMAIL);

        // if email is valid
        $valid_email = validateEmail($email);
        if (strcmp($valid_email, "") == 0)
        {
            // grab password input
            $password_user_input = sanitize($conn, "password");
            
            // if password is valid
            $valid_password = validatePassword($password_user_input);
            if ( strcmp($valid_password, "") == 0)
            {
                // 
                // get results from searching in the database for entered email
                $stmt = $conn->prepare("SELECT * FROM credentials WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                // if failed to connect to the database
                if ($stmt == FALSE)
                {
                    die(mysql_error("Couldn't connect to the database; please try again later. (login)"));
                }
                elseif ($result->num_rows) // if email exists in the database
                {
                    // get the password hash and salts from the database
                    $row = $result->fetch_array(MYSQLI_NUM); // numerically indexed array
                    $password_db_hash = $row[1];
                    $salt_a = $row[2];
                    $salt_b = $row[3];
                    
                    // hash the user's input password with the salts from the database
                    
                    $token = hash("ripemd128", "$salt_a$password_user_input$salt_b");

                    // if passwords match
                    if ($token == $password_db_hash)
                    {
                        // start session
                        session_start();
                        $_SESSION["email"] = $email;
                        $_SESSION["password"] = $token;
                        // DON'T SAVE ACTUAL PASSWORD, use the hash of the password

                        // navigate to main page
                        echo "Welcome $email. <a href=home.php>Click here to continue.</a> (login)";
                    }
                    else
                    {
                        die(input_error("Wrong password; please try again. (login)"));
                    }
                }
                else // if email doesn't exist
                {
                    die(input_error("Email does not exist in the database; please create a new account. (login)"));
                }
                $stmt->close();
                $result->close();
                $conn->close();
            }
            else
            {
                input_error($valid_password);
            }
        }
        else
        {
            input_error($valid_email);
        }
    }



    // HELPER METHODS

    // sanitize user input
    function sanitize($conn, $var)
    {
        $sanitized = $conn->real_escape_string($_POST[$var]);
        $sanitized = stripslashes($sanitized);
        $sanitized = strip_tags($sanitized);
        $sanitized = htmlentities($sanitized);
        return $sanitized;
    }

    // database error
    function mysql_error($msg)
    {
        echo "<br>Database error: " . $msg . "<br>";
    }

    // user input error
    function input_error($msg)
    {
        echo "<br>User input error: " . $msg . "<br>";
    }

    // validate password
    function validatePassword($password)
    {
        if (strlen($password) == 0)
        {
            return "Invalid password: no password was entered. (login)";
        }
        else if (preg_match('/\s/', $password))
        {
            return "Invalid password: no spaces allowed. (login)";
        }
        else if (strlen($password) < 5)
        {
            return "Invalid password: pasword must be 5+ characters long. (login)";
        }
        else if (preg_match("/^[a-z]*$/", $password))
        {
            return "Invalid password: password must contain a lowercase letter. (login)";
        }
        else if (preg_match("/^[A-Z]*$/", $password))
        {
            return "Invalid password: password must contain an uppercase letter. (login)";
        }
        else if (preg_match("/^[0-9]*$/", $password))
        {
            return "Invalid password: password must contain a number. (login)";
        }
        else
        {
            return "";
        }
    }

    // validate email
    function validateEmail($email)
    {
        if (strlen($email) == 0)
        {
            return "Invalid email address: no email was entered. (login)";
        }
        else if ( !filter_var($email, FILTER_VALIDATE_EMAIL) )
        {
            return "Invalid email address: invalid format. (login)";
        }
        else
        {
            return "";
        }
    }
?>