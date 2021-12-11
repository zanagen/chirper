<?php
    // http://localhost/chirper/chirper/settings.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    //------------------------------------------------------------------
    // connect to the database using master account
    //------------------------------------------------------------------

    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_error("Couldn't connect to the database; please try again later. (settings)"));

    echo<<<_END
    <head><title>Chirper Settings</title></head>
    _END;

    //------------------------------------------------------------------
    // change password, screen name, profile image, bio
    //------------------------------------------------------------------

    session_start();
    if (isset($_SESSION["email"]) && isset($_SESSION["password"])) // if logged in
    {
        $email = $_SESSION["email"];
        $password = $_SESSION["password"];
        top_bar();

        // get user data
        $user_data = get_user_data($email, $conn);
        $screenname = $user_data['screenname'];
        $image_path = $user_data['image_path'];
        $bio = $user_data['bio'];
        $unique_id = $user_data['unique_id'];

        if (isset($_POST["change_data"]) && $_POST["change_data"] == "yes")
        {
            display_change_user_data_form();
        }
        else if (isset($_POST["change"]) && $_POST["change"] == "Change")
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
                                $valid_bio = validate_text($bio);
                                if ( strcmp($valid_bio, "") == 0 )
                                {
                                    // update user credentials in the database
                                    update_credentials_table($conn, $email, $screenname, $_FILES["userimage"]["name"], $bio);

                                }
                                else
                                {
                                    input_error($valid_bio);
                                }
                            }
                            else
                            {
                                input_error("No bio. (settings)");
                            }
                        }
                        else
                        {
                            input_error($valid_image);
                        }
                    }
                    else
                    {
                        input_error("No image. (settings)");
                    }
                }
                else
                {
                    input_error($valid_screenname);
                }
            }
            else 
            {
                input_error("No screen name. (settings)");
            }

            display_user_data($email, $screenname, $image_path, $bio);
            display_change_user_data_button();
        }
        else
        {
            display_user_data($email, $screenname, $image_path, $bio);
            display_change_user_data_button();
        }
    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (settings)";
    }

    //------------------------------------------------------------------
    // HTML to display the bio information before the user changes it
    //------------------------------------------------------------------

    function display_user_data($email, $screenname, $image_path, $bio)
    {
        echo<<<_END
            <body style="display: flex; flex-direction: column; background-color: #FFF6F7; font-family: Caveat, cursive; font-size: 20px;">
                <span><b>Email: </b>$email</span>
                <span><b>Screen Name: </b>$screenname</span>
                <div style="display: flex; flex-wrap: nowrap; align-items: center;">
                    <span style="margin-right:10px"><b>Profile Picture: </b></span>
                    <img src="$image_path" alt="$screenname profile pic" width="100" height="100">
                </div>
                <span><b>Bio: </b>$bio</span>
            </div>
            <br>
        _END;
    }

    //------------------------------------------------------------------
    // Display the form used to change user data
    //------------------------------------------------------------------

    function display_change_user_data_form()
    {
        // displays change screenname submit button
        echo<<<_END
        <body style="display: flex; flex-direction: column; background-color: #FFF6F7;">
            <form method="post" action="settings.php" enctype="multipart/form-data"><pre>
                Screen Name: <input required type="text" name="screenname" maxlength="64">
                
                Image Icon: <input required type="file" name="userimage" accept="image/*" width="100" height="100">
                
                Bio: <input required type="text" name="bio" maxlength="128" value="I am new">
                </pre>
                <input type="hidden" name="change_data" value="no">
                <input type="submit" name="change" value="Change">
            </form>
            <form method="post" action ="settings.php" enctype="multipart/form-data">
                <input type="hidden" name="change_data" value="no">
                <input type="submit" name="change" value="Cancel">
            </form>
        </body>
        _END;
    }

    //------------------------------------------------------------------
    // Displays the button used to switch to changing the user data
    //------------------------------------------------------------------

    function display_change_user_data_button()
    {
        echo<<<_END
        <form method="post" action="settings.php" enctype="multipart/form-data">
            <input type="hidden" name="change_data" value="yes">
            <input type="submit" value="Change screen name, profile pic, or bio">
        </form>
        _END;
    }

    //------------------------------------------------------------------
    // Function to chnage user data
    //------------------------------------------------------------------

    function update_credentials_table($conn, $email, $screenname, $image_name, $bio)
    {
        // get results from searching in the database for entered email
        $stmt = $conn->prepare("SELECT * FROM credentials WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // if failed to connect to the database
        if ($stmt == FALSE)
        {
            die(mysql_error("Couldn't connect to the database; please try again later. (settings)"));
        }
        else if ($result->num_rows) // if email exists in the database
        {
            // update record in credentials table
            $image_path = "uploads/" . $image_name;
            $stmt = $conn->prepare("UPDATE credentials SET screenname = ?, image_path = ?, bio = ? WHERE email = ?");
            $stmt->bind_param("ssss", $screenname, $image_path, $bio, $email);
            $stmt->execute();

            if ($stmt == FALSE) 
            {
                die(mysql_error("Failed to update user information in the database; please try again later. (settings)"));
            }
            else
            {
                echo "Succeeded in changing user information.";
            }
        }
        else // if email doesn't exist
        {
            die(input_error("Email does not exist in the database; please create a new account. (settings)"));
        }
        $stmt->close();
        $result->close();
        $conn->close();
    }
?>