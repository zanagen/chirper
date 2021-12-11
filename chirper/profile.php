<?php
    // http://localhost/chirper/chirper/profile.php
    // http://localhost/chirper/chirper/[UNIQUE ID].php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // connect to the database using master account
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_error("Couldn't connect to the database; please try again later. (profile)"));

    echo<<<_END
    <head><title>Chirper Profile</title></head>
    _END;

    //------------------------------------------------------------------
    // Displays content on the user profile
    //------------------------------------------------------------------

    session_start();
    if (isset($_SESSION["email"]) && isset($_SESSION["password"])) // if logged in
    {
        $email = $_SESSION["email"];
        top_bar();

        // get user data
        $user_data = get_user_data($email, $conn);
        $screenname = $user_data['screenname'];
        $image_path = $user_data['image_path'];
        $bio = $user_data['bio'];
        $unique_id = $user_data['unique_id'];

        // display user data
        echo<<<_END
        <body style="display: flex; flex-direction: column; background-color: #FFF6F7; font-family: Caveat, cursive; font-size: 20px;">
            <div style="display: flex; flex-wrap: nowrap;">
                <div style="padding-right: 10px;">
                    <img src="$image_path" alt="$screenname profile pic" width="100" height="100">
                </div>

                <div>
                    <span style="font-weight: bold; font-size: 20px;">Name: $screenname</span>
                    <br>
                    <span>Bio: $bio</span>
                </div>
            </div>
            </body>
        _END;
    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (profile)";
    }

    //------------------------------------------------------------------

?>