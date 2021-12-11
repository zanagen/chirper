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


    //------------------------------------------------------------------
    // Validation
    //------------------------------------------------------------------
    echo<<<_END
        <body style="background-color: #FFF6F7; font-family: Caveat, cursive; font-size: 20px;">
        <script>

            // validate post description
            function validateContent(form){
                if (form.description.value == ""){
                    // open popup / alert box to display errors and prevent form from being submitted by returning false
                    alert("A post description is required.")
                    return false
                }
                else if (form.description.value.length > 256){
                    // open popup / alert box to display errors and prevent form from being submitted by returning false
                    alert("A post cannot contain more than 256 characters.")
                    return false
                }
                else if(!preg_match("/^[-\.\w\s_,!?@*$#%()'\":+=]*$/", form.description.value)){
                    // open popup / alert box to display errors and prevent form from being submitted by returning false
                    alert("A post must contain only letters, numbers, _,-.,!?@*'$\"#%():+='")
                    return false
                }
                // allow form to be submitted by returning true
                return true
            }
        </script>
        </body>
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
        echo longdate("The date is ", time()) . "<br>";

        // display logout button
        logout_form();

        display_content($email, $conn);

        // if post form was submitted
        if (isset($_POST["uploadPost"]))
        {
            push_post_to_database($email, $conn);
        }

    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (home)";
    }

    //------------------------------------------------------------------
    // Displays the conetnt meant to be on the homepage
    //------------------------------------------------------------------

    function display_content($email, $conn)
    {
        $main_page = <<<_END
           
        <div style="display: flex; flex-direction: row; justify-content: space-around;">
            
            <div style="display: flex; flex-basis: 20%; flex-direction: column; border: 3px solid #5D576B; border-radius: 10px; background-color: #FBF8CC">
                <div style ="margin: 10px;">
                <h2 style="margin:0;">Following</h2>
                <p style="margin:0;padding-bottom: 10px;">Display your followers and other users you're following!</p>
                
                <div style="display: flex; flex-direction: column;">

                    <form method="post" action="follow.php" enctype="multipart/form-data">
                        <label> Search: </label> 
                        <input type="text" name="search"> 
                        <input type="submit" name="search" value="search">
                    </form>

                </div>
                    
                <form method="post" action="follow.php" enctype="multipart/form-data">
                        <input type="submit" name="search" value="browse users">
                </form>
                <div style="display: flex; flex-direction: row;">

                    <form method="post" action="follow.php" enctype="multipart/form-data">
                        <input type="submit" name="followers" value="Followers">
                    </form>

                    <form method="post" action="follow.php" enctype="multipart/form-data">
                        <input type="submit" name="following" value="Following">
                    </form>
                </div>
                </div>
            </div>
            <div style="display: flex; flex-basis: 75%; flex-direction: column;">
                <h2>Posts</h2>
                <span style="margin: auto">See posts starting with the most recent!</span>
        _END;
        $main_page .= display_post_form();
        $main_page .= display_posts($conn);
        $main_page .=  <<<_END
            </div>
        </div>
        _END;
        echo $main_page;
    }

    //------------------------------------------------------------------
    // Function made to display a singular post
    //------------------------------------------------------------------

    function display_posts($conn)
    {
        // $all_posts = get_post_data($conn);

        $posts = <<<_END
        <div style="background-color: #ffffff; width:25%; max-height:600px; border-radius: 10px; box-shadow: 5px 5px 10px #787878;">
            <div class="user" style="background-color:#34553d; border-radius: 10px 10px 0px 0px; margin-bottom: 20px;">
                <div class="icon_container" style="float: left; width: 50px; height:50px; background-color:#000000; border-radius: 10px; margin: 10px;">Icon</div>
                <div class="user_info" style="padding: 10px; height: 5%"><b>USER NAME</b></br>00/00/00 00:00AM</div>
            </div>
            <div class="content_container" style="margin: auto;">
                <div class="photo" style="background-color: #787878; width: 90%; height:30%; margin: auto;"></div>
                <div class="description_container" style="background-color: #f8f8f8; width: 90%; margin: auto;">
                <div class="description" style="padding: 10px;">test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test </div>
            </div>
        </div>
        </div>

        <div></div>
        _END;
    }

    //------------------------------------------------------------------
    // Function made to display the form to create a post
    //------------------------------------------------------------------
    function display_post_form()
    {
        return <<<_END
        <div style="border: 3px solid #5D576B; border-radius: 10px; background-color: #FBF8CC">
            <form method="post" action="home.php" onsubmit="return validatePost(this)" enctype="multipart/form-data"><pre style="font-family: Caveat, cursive;">
                <b>Image Upload: </b> <input required type="file" name="userimage" accept="image/*">
                
                <b>Description: </b> <input required type="text" name="description">
                <input type="hidden" name = "uploadPost" value= "upload">
                <input type="submit" value="submit">
                </pre>
            </form>
        </div>
        _END;
    }

    //------------------------------------------------------------------
    // Function to push the post data onto the DB
    //------------------------------------------------------------------

    function push_post_to_database($email, $conn)
    {
        // if image is set
        if (file_exists($_FILES["userimage"]["tmp_name"]))
        {
            $valid_image = uploadImage();
            // if validating and uploading image was successful
            if ( strcmp($valid_image, "") == 0 )
            {
                // if description is set
                if (isset($_POST["description"]) && $_POST["description"] != "")
                {
                    $description = sanitize($conn, "description");

                    // if description is valid
                    $valid_description = validate_text($description);
                    if ( strcmp($valid_description, "") == 0 )
                    {
                        // pass to database

                        // get results from searching in the database for entered email
                        $stmt = $conn->prepare("SELECT * FROM credentials WHERE email = ?");
                        $stmt->bind_param("s", $email);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // if failed to connect to the database
                        if ($stmt == FALSE)
                        {
                            die(mysql_error("Couldn't connect to the database; please try again later. (home)"));
                        }
                        else if ($result->num_rows) // if email exists in the database
                        {
                            // path to image
                            $image_path = "uploads/" . $_FILES["userimage"]["name"];

                            echo $email . "; " . $image_path . "; " . $description;

                            // push to database

                            // $stmt = $conn->prepare("INSERT INTO post(email, post_image_path, post_description) VALUES(?, ?, ?)");
                            // $stmt->bind_param("sss", $email, $image_path, $description);
                            // $stmt->execute();
                            // $result = $stmt->get_result();

                            //tried regular way of inserting
                            $query = "INSERT INTO post(email, post_image_path, post_description) VALUES($email, $image_path, $description)";
                            $result = $conn->query($query);

                            if (!$result)
                            {
                                mysql_error("Failed to add new post to database; please try again later. (home)");
                            }
                            
                        }
                        else // if email doesn't exist
                        {
                            die(input_error("Email does not exist in the database; please create a new account. (home)"));
                        }
                        $stmt->close();
                        //$result->close();
                        $conn->close();


                    }
                }
            }
        }
    }

    //-----------------------------------------------------------------------------------------------------
    // HELPER METHODS
    //-----------------------------------------------------------------------------------------------------

    //------------------------------------------------------------------
    // Destroys session data
    //------------------------------------------------------------------

    function destroy_session_data()
    {
        $_SESSION = array();
        setcookie(session_name(), "", time() - 2000000, '/');
        session_destroy();
    }

    //------------------------------------------------------------------
    //Creates a timestamp in the correct format to be pushed to the db
    //------------------------------------------------------------------
    function longdate($text, $timestamp)
    {
        return $text . date("l F jS Y", $timestamp) . "<br>";
    }
?>