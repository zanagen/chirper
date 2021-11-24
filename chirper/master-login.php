<?php
    // master account with all privileges
    // used to add user accounts (and user data) to the database
    $hn = 'localhost';
    $un = 'admin';
    $pw = 'admin';
    $db = 'chirper_db';

    /*
    mysql -u root –p
    `enter`

    CREATE DATABASE chirper_db;
    USE chirper_db;
    CREATE TABLE credentials(
        email VARCHAR(64) PRIMARY KEY,
        password VARCHAR(128) NOT NULL,
        salt_a INT NOT NULL,
        salt_b INT NOT NULL
    );
    CREATE TABLE file_data(
        email VARCHAR(64) NOT NULL,
        file_name VARCHAR(64) NOT NULL,
        content VARCHAR(65365) NOT NULL,
        CONSTRAINT `fk_email`
            FOREIGN KEY (email) REFERENCES credentials (email)
            ON DELETE CASCADE
            ON UPDATE RESTRICT
    );

    CREATE USER 'admin'@'localhost' IDENTIFIED BY 'admin';
    GRANT ALL ON chirper_db.credentials TO 'admin'@'localhost';
    GRANT ALL ON chirper_db.file_data TO 'admin'@'localhost';


    to delete rows in a table
    DELETE FROM tablename WHERE condition

    user accounts made for this hw:
        zanagen@yahoo.com Password1
        greg_abr@yahoo.com Password1

     */

     /**
      * TODO: 
      * hash of password is fixed in size - set password to CHAR(32) - check the size (maybe from midterm 1?)
      * implement session security - lecture 12 slides 18-35
      */
?>