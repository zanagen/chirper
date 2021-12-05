<?php
    // http://localhost/chirper/chirper/signup.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // connect to the database using master account
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die("Couldn't connect to the database; please try again later. (signup)");

    // tab name
    echo<<<_END
    <head><title>Chirper Signup</title></head>
    _END;

    // JavaScript validation called in signup_html()
    echo<<<_END
    <body>
        <script>

            // validate email and password
            function validate(form)
            {
                // gather error messages
                fail = validateEmail(form.email.value)
                fail += validatePassword(form.password.value)
                fail += validateScreenname(form.screenname.value)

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

            // checks if screen name is valid
            //      must be longer than 5 characters long
            //      no spaces
            //      only upper / lower case letters, numbers, underscore, and dash allowed
            function validateScreenname(field)
            {
                if ( field == "" )
                {
                    return "No screen name was entered. "
                }
                else if ( field.length < 5 )
                {
                    return "Screen names must be at least 5 characters long. "
                }
                else if ( /\s/.test(field) )
                {
                    // if password contains any whitespace
                    return "Screen name must not contain spaces. "
                }
                else if ( /[^a-zA-Z0-9_-]/.test(field) )
                {
                    return "Only the following characters are allowed for screen names: a-z, A-Z, 0-9, -, and _. "
                }
                else
                {
                    return ""
                }
            }
        </script>
    </body>
    _END;





    // display the signup form
    signup_html();

    // if hidden variable is set (in this case, ALWAYS TRUE when signup is submitted)
    if (isset($_POST["signup"]))
    {
        // add new user account to the database
        add_user($conn);
    }

    // html for registration: email, password
    // hidden field - used to check if signing up
    // 2 forms
    //      1 - takes in signup info
    //      2 - returns to login page
    function signup_html()
    {
        echo "SIGNUP PAGE<br>";
        echo<<<_END
        <!-- onsubmit="return validate(this)" - calls JavaScript function -->
        <!-- checks if form's user input is valid or not -->
        <form method="post" action="signup.php" onsubmit="return validate(this)" enctype="multipart/form-data">
            <input type="hidden" name="signup" value="signup">    
            Email: <input required type="email" name="email" maxlength="64">
            </br>
            Password: <input required type="password" name="password" maxlength="64">
            </br>
            Screen Name: <input required type="text" name="screenname" maxlength="64">
            </br>
            Image Icon: <input required type="file" name="userimage" accept="image/*" width="100" height="100">
            </br>
            Bio: <input required type="text" name="bio" maxlength="128" value="I am new">
            </br>
            <input type="submit" value="Submit">
        </form>
        <form method="post" action="login.php" enctype="multipart/form-data">
            <input type="submit" value="Click Here to Return to the Log In Page">
        </form>
        _END;
    }

    // add a user to the database
    function add_user($conn)
    {
        // if email is set
        if (isset($_POST["email"]) && $_POST["email"] != "")
        {
            $email = filter_var(sanitize($conn, "email"), FILTER_SANITIZE_EMAIL);

            // if email is valid
            $valid_email = validateEmail($email);
            if (strcmp($valid_email, "") == 0)
            {
                // if password is set
                if (isset($_POST["password"]) && $_POST["password"] != "")
                {
                    $password = sanitize($conn, "password");

                    // if password is valid
                    $valid_password = validatePassword($password);
                    if ( strcmp($valid_password, "") == 0)
                    {
                        // if screenname is set
                        if (isset($_POST["screenname"]) && $_POST["screenname"] != "")
                        {
                            $screenname = sanitize($conn, "screenname");
                            
                            // if screenname is valid
                            $valid_screenname = validateScreenname($screenname);
                            if ( strcmp($valid_screenname, "") == 0)
                            {
                                // if image is set
                                if (file_exists($_FILES["userimage"]["tmp_name"]))
                                {
                                    $valid_image = uploadImage();

                                    // if validating and uploading image was successful
                                    if ( strcmp($valid_image, "") == 0 )
                                    {
                                        // if bio is set
                                        if (isset($_POST["bio"]) && $_POST["bio"] != "")
                                        {
                                            $bio = sanitize($conn, "bio");

                                            // if bio is valid
                                            $valid_bio = validate_bio_contents($bio);
                                            if ( strcmp($valid_bio, "") == 0 )
                                            {
                                                // pass everything into database

                                                // create salts and hash the password to be stored
                                                $salt_a = rand(1, 10000);
                                                $salt_b = rand(1, 10000);
                                                $hash = hash("ripemd128", "$salt_a$password$salt_b");

                                                // insert user credentials to the database
                                                insert_to_credentials_table($conn, $email, $hash, $salt_a, $salt_b, $screenname, $_FILES["userimage"]["name"], $bio);








                                            }
                                            else
                                            {
                                                input_error($valid_bio);
                                            }
                                        }
                                        else
                                        {
                                            input_error("No bio. (signup)");
                                        }
                                    }
                                    else
                                    {
                                        input_error($valid_image);
                                    }
                                }
                                else
                                {
                                    input_error("No image. (signup)");
                                }
                            }
                            else
                            {
                                input_error($valid_screenname);
                            }
                        }
                        else 
                        {
                            input_error("No screen name. (signup)");
                        }
                    }
                    else
                    {
                        input_error($valid_password);
                    }
                }
                else
                {
                    input_error("No password. (signup)");
                }
            }
            else
            {
                input_error($valid_email);
            }
        }
        else
        {
            input_error("No email. (signup)");
        }
    }

    // insert into credentials table
    function insert_to_credentials_table($conn, $email, $password_hash, $salt_a, $salt_b, $screenname, $image_name, $bio)
    {
        // check if user credentials already exist
        $stmt = $conn->prepare("SELECT email FROM credentials WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->num_rows;

        // if user account already exists, throw error
        if ($rows != 0)
        {
            input_error("Email already exists; either log in or use a different email to create a new account. (signup)");
        }
        else
        {
            // add new user data
            // email, password hash, salt1, salt2, screen name, image path, bio

            // path to image
            $image_path = "uploads/" . $image_name;
            $unique_id = uniqid();

            $stmt = $conn->prepare("INSERT INTO credentials VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiissss", $email, $password_hash, $salt_a, $salt_b, $screenname, $image_path, $bio, $unique_id);
            $stmt->execute();

            if ($stmt == FALSE) 
            {
                die(mysql_error("Failed to add new user to the database; please try again later. (signup)"));
            }
            else
            {
                echo "Succeeded in adding new user to the database. <a href=home.php>Click here to continue.</a> (signup)";
            }
        }
        
        $stmt->close();
        $conn->close();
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

    // user input error
    function input_error($msg)
    {
        echo "<br>User input error: " . $msg . "<br>";
    }

    // database error
    function mysql_error($msg)
    {
        echo "<br>Database error: " . $msg . "<br>";
    }

    // validate password
    function validatePassword($password)
    {
        if (strlen($password) == 0)
        {
            return "Invalid password: no password was entered. (signup)";
        }
        else if (preg_match('/\s/', $password))
        {
            return "Invalid password: no spaces allowed. (signup)";
        }
        else if (strlen($password) < 5)
        {
            return "Invalid password: pasword must be 5+ characters long. (signup)";
        }
        else if (preg_match("/^[a-z]*$/", $password))
        {
            return "Invalid password: password must contain a lowercase letter. (signup)";
        }
        else if (preg_match("/^[A-Z]*$/", $password))
        {
            return "Invalid password: password must contain an uppercase letter. (signup)";
        }
        else if (preg_match("/^[0-9]*$/", $password))
        {
            return "Invalid password: password must contain a number. (signup)";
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
            return "Invalid email address: no email was entered. (signup)";
        }
        else if ( !filter_var($email, FILTER_VALIDATE_EMAIL) )
        {
            return "Invalid email address: invalid format. (signup)";
        }
        else
        {
            return "";
        }
    }

    // validate screen name
    function validateScreenname($screenname)
    {
        if (strlen($screenname) == 0)
        {
            return "Invalid screen name: no screen name was entered. (signup)";
        }
        else if (strlen($screenname) < 5)
        {
            return "Invalid screen name: screen name must be 5+ characters long. (signup)";
        }
        else if (preg_match('/\s/', $screenname))
        {
            return "Invalid screen name: no spaces allowed. (signup)";
        }
        else if (!preg_match("/^[-A-Za-z0-9_]*$/", $screenname))
        {
            return "Invalid screen name: only letters, numbers, underscores, and dashes are allowed. (signup)";
        }
        else
        {
            return "";
        }
    }

    // validate image
    // reference: https://www.w3schools.com/php/php_file_upload.asp
    // can also do similarly to Fabio's Lecture 5 slides
    function uploadImage()
    {
        $err_msg = "";

        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["userimage"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        if(isset($_POST["submit"])) 
        {
            $check = getimagesize($_FILES["userimage"]["tmp_name"]);
            if($check !== false) 
            {
                echo "File is an image - " . $check["mime"] . ".";
                $uploadOk = 1;
            } 
            else 
            {
                $err_msg .= "File is not an image. ";
                $uploadOk = 0;
            }
        }

        // Check if file already exists
        if (file_exists($target_file)) 
        {
            $err_msg .= "Sorry, file already exists. ";
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES["userimage"]["size"] > 50000) 
        {
            $err_msg .= "Sorry, your file is too large. ";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) 
        {
            $err_msg .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. ";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) 
        {
            $err_msg .= "Sorry, your file was not uploaded. ";
        } 
        else // if everything is ok, try to upload file
        {
            if (move_uploaded_file($_FILES["userimage"]["tmp_name"], $target_file)) 
            {
                echo "The file ". htmlspecialchars( basename( $_FILES["userimage"]["name"])). " has been uploaded.";
            } 
            else 
            {
                $err_msg .= "Sorry, there was an error uploading your file. ";
            }
        }

        if ($err_msg == "")
        {
            return "";
        }
        else
        {
            return $err_msg . " (signup)";
        }
    }

    // validate bio contents
    // allowed: word characters (letters, numbers, '_'), special characters '-.,!?@*'$"#%():+='
    function validate_bio_contents($bio)
    {
        if (preg_match("/^[-\.\w\s_,!?@*$#%()'\":+=]*$/", $bio) && strlen($bio) != 0)
        {
            return "";
        }
        return "Invalid bio: only the following characters are allowed: word characters (letters, numbers, '_'), special characters '-.,!?@*'$\"#%():+=' (signup)";
    }
?>