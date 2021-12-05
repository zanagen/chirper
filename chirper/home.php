<?php
    // http://localhost/chirper/chirper/home.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // login to database using master account that was given privileges
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_connection_error("Couldn't connect to the database; please try again later. (home)"));

    

    echo<<<_END
    <head><title>Chirper Home</title></head>
    _END;

    top_bar();

    // echo<<<_END
    // <div className="topbar" style="font-weight: bold; font-size: 30px;">
    //     <a href='home.php'>Chirper</a>
    //     <div style="float:right">
    //         <a href='settings.php' style="margin:20px;">Settings</a>
    //         <a href='profile.php'>Profile</a>
    //     </div>
        
    // </div>
    // _END;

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
        echo longdate("The date is ", time());

        // display logout button
        logout_form();

        // display content data preview or full display (preview set to default)
        display_full_content_data_html();
        
        // display form to insert user data
        display_form();
        
        // insert data if user submitted data to add to the database
        if (isset($_POST["insert"]))
        {
            insert_data($conn, $email);
        }

        // display user data
        display_data($conn, $email);

    }
    else // session isn't fresh, prompt user to login again
    {
        echo "Please <a href='login.php'>click here</a> to log in. (home)";
    }

    // displays html form
    function display_form()
    {
        // displays textbox, input file, and submit button
        echo<<<_END
        <form method="post" action="home.php" enctype="multipart/form-data">
            Name: <input required type="text" name="name" maxlength="64">
            </br>
            Select File: <input required type="file" name="content" size="10"/>
            </br>
            <input type="hidden" name="insert" value="insert">
            <input type="submit" value="Submit">
        </form>
        <br>
        _END;
    }

    // displays logout html form
    function logout_form()
    {
        // displays logout submit button
        echo<<<_END
        <br>
        <form method="post" action="login.php" enctype="multipart/form-data">
            <input type="hidden" name="logout" value="logout">
            <input type="submit" value="Logout">
        </form>
        <br>
        _END;
    }

    function display_data($conn, $email)
    {
        // get results from serching in the database for user-related data
        $stmt = $conn->prepare("SELECT * FROM file_data WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->num_rows;

        echo "Your data:<br><br>";

        // if failed to connect to the database
        if ($stmt == FALSE)
        {
            die(mysql_error("Couldn't connect to the database; please try again later. (home)"));
        }
        elseif ($rows) // if email exists in the database
        {
            for ($row_num = 0; $row_num < $rows; $row_num++)
            {
                // fetch 1 row / record of data from the table
                $result->data_seek($row_num);
                $row = $result->fetch_array(MYSQLI_ASSOC);

                // print out data
                echo "Name: " . $row['file_name'] . "<br>File Content: ";
                //File Content: <pre>" . $row['content'] . "</pre>";

                if (isset($_POST['display']) && $_POST['display'] == "display_full") // display full content
                {
                    echo "<pre>" . $row['content'] . "</pre>";
                }
                else // display file content preview (first 3 lines)
                {
                    echo get_first_three_lines_of_multi_line_content($row['content']) . "<br>";
                }
            }
        }
        else if ($rows == 0)
        {
            echo "You currently don't have any content saved (home)<br>";
        }
        else // if email doesn't exist
        {
            echo "$rows";
            die(input_error("Email does not exist in the database; please create a new account. (home)"));
        }
        $stmt->close();
        $result->close();
    }

    // inserts a new row / record data into the table
    function insert_data($conn, $email)
    {
        // to add another record, use POST
        // isset() - checks if variable is set - declared and not null

        // check if name is not empty
        if (isset($_POST['name']) && $_POST['name'] != '')
        {
            // get name from text box
            $name = get_post($conn, 'name');
            
            // validate name
            if (validate_name($name))
            {
                // check if file was uploaded
                if (file_exists($_FILES['content']['tmp_name']))
                {
                    // if file extension = .txt, save to $ext
                    switch($_FILES['content']['type']) {
                        case 'text/plain' : 
                            $ext = 'txt';
                            break;
                        default : 
                            $ext = ''; 
                            break;
                    }
                    // if file extension = .txt, upload file
                    // else return error message
                    if ($ext == "txt") {
                        // get file contents
                        $contents = file_get_contents(htmlentities($_FILES['content']['tmp_name']));

                        // validate file contents
                        if (validate_contents($contents))
                        {
                            upload_and_insert_data($name, $contents, $ext, $email);
                        }
                        else
                        {
                            input_error("Invalid file contents. (home)");
                        }
                    }
                    else
                    {
                        input_error("Invalid file type; only text files accepted. (home)");
                    }
                }
                else
                {
                    input_error("Must upload a text file. (home)");
                }
            }
            else
            {
                input_error("Invalid name. (home)");
            }
        }
        else
        {
            input_error("Must include a name. (home)");
        }
    }

    // uploads the text file and inserts data into the database table
    function upload_and_insert_data($name, $contents, $ext, $email)
    {
        // upload file
        $n = "textFile.$ext";
        move_uploaded_file(htmlentities($_FILES['content']['tmp_name']), $n);
        echo "Uploaded file '$name' as '$n'.<br>";

        // TODO: try not hardcoding this...
        $conn = new mysqli("localhost", 'admin', 'admin', 'chirper_db');
        if ($conn->connect_error) die(mysql_connection_error("Couldn't connect to the database; please try again later. (home)"));
        
        // insert data into table in database using placeholders
        $stmt = $conn->prepare('INSERT INTO file_data VALUES(?, ?, ?);');
        $stmt->bind_param('sss', $email, $name, $contents);
        $stmt->execute();
        $inserted = $stmt->affected_rows;

        // see if inserting into the database was successful
        if ($inserted == 1)
        {
            printf("%d Row inserted.\n\n", $inserted);
        }
        else
        {
            echo mysql_connection_error("Couldn't insert into the database; please try again later. (home)");
        }
        $stmt->close();
    }

    // html form for user to choose to display full content or not
    function display_full_content_data_html()
    {
        // displays logout submit button
        echo<<<_END
        <br>
        <form method="post" action="home.php" enctype="multipart/form-data">
            <input type="hidden" name="display" value="display_full">
            <input type="submit" value="Display full content">
        </form>
        <form method="post" action="home.php" enctype="multipart/form-data">
            <input type="hidden" name="display" value="display_preview">
            <input type="submit" value="Display preview of content">
        </form>
        <br>
        _END;
    }



    // HELPER METHODS

    // destroy session data
    function destroy_session_data()
    {
        $_SESSION = array();
        setcookie(session_name(), "", time() - 2000000, '/');
        session_destroy();
    }

    // database error
    function mysql_connection_error($msg)
    {
        echo "<br>Database connection error: " . $msg . "<br>";
    }

    // sanitizes name and contents
    function get_post($conn, $var)
    {
        return $conn->real_escape_string($_POST[$var]);
    }

    // validates text from the text box
    // allowed: uppercase letters, lowercase letters, '-', '_'
    function validate_name($input)
    {
        if (preg_match("/^[-A-Za-z_]*$/", $input))
        {
            return true;
        }
        return false;
    }

    // validates text file contents
    // allowed: word characters (letters, numbers, '_'), special characters '-.,!?@*'$"#%():+='
    function validate_contents($input)
    {
        if (preg_match("/^[-\.\w\s_,!?@*$#%()'\":+=]*$/", $input) && strlen($input) != 0)
        {
            return true;
        }
        return false;
    }

    // user input error
    function input_error($msg)
    {
        echo "<br>User input error: " . $msg . "<br>";
    }

    // time
    function longdate($text, $timestamp)
    {
        return $text . date("l F jS Y", $timestamp) . "<br>";
    }
    
    // takes in multi-line file content and returns first 3 lines 
    function get_first_three_lines_of_multi_line_content($input)
    {
        // split at endline character \n
        $lines = preg_split("/(\r\n|\n|\r)/",$input);
        if (count($lines) < 3) // if content is < 3 lines
        {
            return "<pre>" . $input . "</pre>";
        }
        else // only print first 3 lines of content
        {
            $first_three_lines = $lines[0] . "\n" . $lines[1] . "\n" . $lines[2] . "\n";
            return "<pre>" . $first_three_lines . "...</pre>";
        }
    }
?>