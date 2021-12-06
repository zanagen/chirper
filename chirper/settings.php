<?php
    // http://localhost/chirper/chirper/settings.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // connect to the database using master account
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_error("Couldn't connect to the database; please try again later. (settings)"));

    echo<<<_END
    <head><title>Chirper Settings</title></head>
    _END;

    // change password, screen name, profile image, bio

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

        echo<<<_END
            <div style="display: flex; flex-direction: column;">
                <span><b>Email: </b>$email</span>
                <span><b>Screen Name: </b>$screenname</span>
                <div style="display: flex; flex-wrap: nowrap; align-items: center;">
                    <span style="margin-right:10px"><b>Profile Picture: </b></span>
                    <img src="$image_path" alt="$screenname profile pic" width="100" height="100">
                </div>
                <span><b>Bio: </b>$bio</span>
            </div>
        _END;

        display_change_screenname_form();

        if (isset($_POST["change_screenname"]))
        {
            $new_screenname = sanitize($conn, "screenname");

            // if screenname is valid
            $valid_screenname = validateScreenname($screenname);
            if ( strcmp($valid_screenname, "") == 0)
            {
                change_screenname($email, $new_screenname, $conn);
            }
        }
    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (settings)";
    }

    function display_change_screenname_form()
    {
        // displays change screenname submit button
        echo<<<_END
        <form method="post" action="settings.php" enctype="multipart/form-data">
            Screen Name: <input required type="text" name="screenname" maxlength="64">
            <br>
            <input type="hidden" name="change_screenname" value="yess">
            <input type="submit" value="Change Screen Name">
        </form>
        _END;
    }

    function change_screenname($email, $new_screenname, $conn)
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
            $stmt = $conn->prepare("UPDATE credentials SET screenname = ? WHERE email = ?");
            $stmt->bind_param("ss", $new_screenname, $email);
            $stmt->execute();

            if ($stmt == FALSE) 
            {
                die(mysql_error("Failed to add new user to the database; please try again later. (settings)"));
            }
            else
            {
                echo "Succeeded in changing Screen Name. (settings)";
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