<?php
    //------------------------------------------------------------------
    // Helper Method File
    //
    // Many of these files are used within multiple files 
    // and are here for convenience.
    //------------------------------------------------------------------

    //------------------------------------------------------------------
    // Page Elements
    // This section includes functions that create parts of our webpage
    //------------------------------------------------------------------

    //---------------------------------
    // Top Navigation Bar Display
    // Used on every logged-in page
    //---------------------------------

    function top_bar()
    {
        echo<<<_END
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Caveat|Courgette">
        <div className="topbar" style="float: left; width:100vw; font-weight: bold; font-size: 30px; background-color:#a2aff1; margin-bottom:20px; font-family:Courgette, cursive; border-radius: 100px 0px 0px 100px; box-shadow: 5px 5px #392F5A;">
            <a href='home.php' style="font-size: 60px; text-decoration: none; color:#392f5a; margin:10px; padding: 5px;">Chirper</a>
            <div style="float:right; padding-top: 20px; padding-right: 10px">
                <a href='settings.php' style="text-decoration: none; color:#392F5A; margin:20px;">Settings</a>
                <a href='profile.php' style="text-decoration: none; color:#392F5A; padding: 10px;">Profile</a>
            </div>
        </div>
        _END;
    }

    //---------------------------------
    // Displays the form that allows the user to logout
    // Used on every logged-in page
    //---------------------------------

    function logout_form()
    {
        // displays logout submit button
        echo<<<_END
        <form method="post" action="login.php" enctype="multipart/form-data">
            <input type="hidden" name="logout" value="logout">
            <input type="submit" value="Logout">
        </form>
        _END;
    }

    //---------------------------------
    // Credentials User Data
    // Takes in email and connection
    // Queries credentials table
    // Returns screen name, profile image path, user's bio, and unique id
    //---------------------------------

    function get_user_data($email, $conn)
    {
        // get results from searching in the database for entered email
        $stmt = $conn->prepare("SELECT * FROM credentials WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // if failed to connect to the database
        if ($stmt == FALSE)
        {
            die(mysql_error("Couldn't connect to the database; please try again later. (helper)"));
        }
        else if ($result->num_rows) // if email exists in the database
        {
            // pull row data
            $row = $result->fetch_array(MYSQLI_ASSOC);

            $user_data['screenname'] = $row['screenname'];
            $user_data['image_path'] = $row['image_path'];
            $user_data['bio'] = $row['bio'];
            $user_data['unique_id'] = $row['unique_id'];
            
            return $user_data;
        }
        else // if email doesn't exist
        {
            die(input_error("Email does not exist in the database; please create a new account. (helper)"));
        }
        $stmt->close();
        $result->close();
        $conn->close();
    }

    function get_post($conn, $var)
    {
        return $conn->real_escape_string($_POST[$var]);
    }

    //------------------------------------------------------------------
    // Sanitizing
    //------------------------------------------------------------------

    //---------------------------------
    // Sanitize user input
    //---------------------------------

    function sanitize($conn, $var)
    {
        $sanitized = $conn->real_escape_string($_POST[$var]);
        $sanitized = stripslashes($sanitized);
        $sanitized = strip_tags($sanitized);
        $sanitized = htmlentities($sanitized);
        return $sanitized;
    }
    
    //------------------------------------------------------------------
    // Validation
    //------------------------------------------------------------------
    

    //---------------------------------
    // Validate password
    //---------------------------------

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

    //---------------------------------
    // Validate email
    //---------------------------------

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

    //---------------------------------
    // Validate image
    // reference: https://www.w3schools.com/php/php_file_upload.asp
    // can also do similarly to Fabio's Lecture 5 slides
    //---------------------------------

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
        if ($_FILES["userimage"]["size"] > 500000) 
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
                echo "The file ". htmlspecialchars( basename( $_FILES["userimage"]["name"])). " has been uploaded.\n";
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

    //---------------------------------
    // validate user-input text text
    // allowed: word characters (letters, numbers, '_'), special characters '-.,!?@*'$"#%():+='
    //---------------------------------

    function validate_text($input)
    {
        if (preg_match("/^[-\.\w\s_,!?@*$#%()'\":+=]*$/", $input) && strlen($input) != 0)
        {
            return "";
        }
        return "Invalid text: only the following characters are allowed: word characters (letters, numbers, '_'), special characters '-.,!?@*'$\"#%():+=' (signup)";
    }

    //---------------------------------
    // Validate screen name
    //---------------------------------
    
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
    
    //------------------------------------------------------------------
    // Errors
    //------------------------------------------------------------------

    //---------------------------------
    // Database error
    //---------------------------------
    
    function mysql_error($msg)
    {
        echo "<br>Database error: " . $msg . "<br>";
    }

    //---------------------------------
    // User input error
    //---------------------------------

    function input_error($msg)
    {
        echo "<br>User input error: " . $msg . "<br>";
    }

?>