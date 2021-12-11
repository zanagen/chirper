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

    //------------------------------------------------------------------
    // Session Code
    //------------------------------------------------------------------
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



        // if post form was submitted
        if (isset($_POST["following"]))
        {
            get_follows($conn, $email);
            
        }
        else if (isset($_POST["followers"]))
        {
            get_followers($conn, $email);
        }
        else if (isset($_POST["search"]))
        {
            display_all_users($conn);
        }
        else if (isset($_POST['follow_user']) && isset($_POST['row_email']))
        {
            display_all_users($conn);
            $email_to_follow = get_post($conn, "row_email");
            echo $email."<br>";
            echo $email_to_follow;
            follow($conn, $email, $email_to_follow);

        }
        else{
            echo "there was an error";
        }


    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (home)";
    }

    //------------------------------------------------------------------
    // Function to display all users
    //------------------------------------------------------------------

    function display_all_users($conn){
        $query = "SELECT * FROM credentials";
        $result = $conn->query($query);
        if (!$result) {
            mysql_error("error - follows"); 
        }
        $rows = $result->num_rows; //returns number of frows.

        //make a query that selects all the users, will display only emails with a follow button next to it. 
        for ($j=0; $j<$rows; ++$j){
            $result->data_seek($j);
            $row = $result->fetch_array(MYSQLI_ASSOC);  //saves the entire row into a variable

            $row_email = $row['email'];
            echo 'User: '.$row_email."<br>";
            echo<<<_END
               <form action="follow.php" method="post">
                <input type="hidden" name="follow_user" value="yes">
                <input type="hidden" name="row_email" value="$row_email">
                <input type="submit" value="FOLLOW"></form>


            _END; 



            
        }
        $result->close();


        
    }

    //------------------------------------------------------------------
    //Gets the users's follows. 
    // Returns the people that the user is following. 
    //------------------------------------------------------------------

    function get_follows($conn, $email){
        // get results from searching in the database for entered email
        $query = "SELECT * FROM credentials WHERE email="."'$email';";
        $result = $conn->query($query);
        if (!$result) 
        {
            mysql_error("error - getting user follows failed"); 
        }
        
        else if ($result->num_rows) // if email exists in the database
        {
            $rows = $result->num_rows;
            
            for ($j=0; $j<$rows; ++$j){
                $result->data_seek($j);
                $row = $result->fetch_array(MYSQLI_ASSOC);  //saves the entire row into a variable
    
                $row_email = $row['following_user']; //returns user's follows
                echo 'User: '.$row_email."<br>";
    
            }
            $result->close();

        }
    }

    //------------------------------------------------------------------
    //
    // !!!!!NOT FINISHED!!!!!
    //
    // Gets the user's followers.
    // Returns a list of people that follows the user. 
    //------------------------------------------------------------------

    function get_followers($conn, $following_user){
        // get results from searching in the database for entered email
        $query = "SELECT * FROM credentials WHERE following_user="."'$following_user';";
        $result = $conn->query($query);
        if (!$result) 
        {
            mysql_error("error - getting user followers failed"); 
        }
        
        else if ($result->num_rows) // if email exists in the database
        {
            $rows = $result->num_rows;
            
            for ($j=0; $j<$rows; ++$j){
                $result->data_seek($j);
                $row = $result->fetch_array(MYSQLI_ASSOC);  //saves the entire row into a variable
    
                $row_email = $row['email']; //returns user's follows
                echo 'User: '.$row_email."<br>";
            }
            $result->close();

        }


    }
    
    //------------------------------------------------------------------
    // Function that allows the user to follow someone
    //------------------------------------------------------------------

    function follow($conn, $user_email, $email2){
        $query = "INSERT INTO follow VALUES" . "('$user_email', '$email2');";
        echo "<br>".$query;
        $result = $conn->query($query);
        if (!$result) mysql_error("add new follow error."); 
        //$result->close();    // error gets thrown for some reason and I dont understand. I know I am supposed to close connections when I open them. 
    }

    


?>