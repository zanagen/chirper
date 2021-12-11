<?php

//Function to make post
// Contains user data (icon + name), timestamp, picture, description (256 characters)


//SELECT * from post where email = EMAIL and post_timestamp = TIMESTAMP;


    //---------------------------------
    // JavaScript validation called in post
    //---------------------------------

    echo<<<_END
            <script>
            function validatePost(form){
                fail = validateContent()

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

            function validateContent(field){
                if (field == ""){
                    return "A post description is required."
                }
                else if (field.length > 256){
                    return "A post cannot contain more than 256 characters."
                }
                else if(!preg_match("/^[-\.\w\s_,!?@*$#%()'\":+=]*$/", field)){
                    return "A post must contain only letters, numbers, _,-.,!?@*'$\"#%():+='"
                }
                return ""
            }
            </script>
    _END;


function post($email, $time){
	echo <<<_END
<html>
	<div class="post_container" style="background-color: #ffffff; width:25%; max-height:600px; border-radius: 10px; box-shadow: 5px 5px 10px #787878;">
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
</html>
_END;
}

function postForm(){
    echo <<<_END
	<body>
        <form method="post" action="post.php" onsubmit="return validatePost(this)" enctype="multipart/form-data">
            <b>Image Upload</b> <input required type="file" name="userimage" accept="image/*">
            <b>Description:</b> <input required type="text" name="description">
            <input type="hidden" name = "upload" value= "upload">
            <input type="submit" value="submit">
        </form>
    </body>
_END;
}

function addPost($connection){

    if (isset($_POST["upload"])) { 
        if (file_exists($_FILES["userimage"]["tmp_name"])) {
            $valid_image = uploadImage();

            // if validating and uploading image was successful
            if (strcmp($valid_image, "") == 0) {
                if(isset($_POST["description"])){
                    $description = sanitize($connection, "description");
                    $valid_description = validate_text($description);
                    if (strcmp($valid_description, "") == 0) {
                        //insert_to_credentials_table($conn, $email, $hash, $salt_a, $salt_b, $screenname, $_FILES["userimage"]["name"], $bio);
                        
                    }

                }
            }
        }
    }

}

postForm();


//What needs to be done:

//User types into post
//Post is checked for validation and sanitation 
//Post shows up on page

//Validate input into the post form
//Have post function use user data (icon + name), timestamp, picture, description (256 characters)

//------------------------------------------------------------------
// validate image
    // reference: https://www.w3schools.com/php/php_file_upload.asp
    // can also do similarly to Fabio's Lecture 5 slides
//------------------------------------------------------------------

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

?>