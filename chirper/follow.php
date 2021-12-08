<?php
    // http://localhost/chirper/chirper/home.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // login to database using master account that was given privileges
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_error("Couldn't connect to the database; please try again later. (home)"));

    echo<<<_END
    <head><title>Chirper Home</title></head>
    _END;

    top_bar();

    // start session
    session_start();
    if (isset($_POST["logout"])) // if loging out
    {
        // destroy session and data
        destroy_session_data();
        $conn->close();
    }
    else if (isset($_SESSION["email"]) && isset($_SESSION["password"])) // if logged in
    {
        $email = $_SESSION["email"];
        echo "Welcome $email<br>";

        // display logout button
        logout_form();



        // if post form was submitted
        if (isset($_POST["following"]))
        {
            echo "following is set";         //TO DO HERE SPIT OUT YOUR QUERIES
        }
        else if (isset($_POST["followers"]))
        {
            echo "followers is set";         //TO DO HERE SPIT OUT YOUR QUERIES
        }
        else{
            echo "there was an error";
        }


    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (home)";
    }




    function display_content(){
        return 0;
    }

?>