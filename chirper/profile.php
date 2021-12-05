<?php
    // http://localhost/chirper/chirper/profile.php
    // http://localhost/chirper/chirper/[UNIQUE ID].php

    // login to database using master account that was given privileges
    require_once'master-login.php';
    $conn = new mysqli($hn, $un, $pw, $db);
    if ($conn->connect_error) die(mysql_connection_error("Couldn't connect to the database; please try again later. (home)"));

?>