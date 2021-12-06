<?php
    // http://localhost/chirper/chirper/settings.php

    require_once "master-login.php";
    require_once "helper_methods.php";

    // connect to the database using master account
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_error("Couldn't connect to the database; please try again later. (home)"));

    echo<<<_END
    <head><title>Chirper Settings</title></head>
    _END;

    top_bar();

    // change password, screen name, profile image, bio
?>