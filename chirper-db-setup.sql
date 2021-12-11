-- This file contains all database instructions
-- Generates: database, database tables, master login user account

-- mysql -u root –p
-- `enter`


-- create and use the database
CREATE DATABASE chirper_db;
USE chirper_db;

-- create the user credentials table
-- email, hashed password, salt1, salt2, screenname, image reference (IDK HOW TO DO THIS YET), bio
CREATE TABLE credentials(
    email VARCHAR(64) PRIMARY KEY,
    password CHAR(32) NOT NULL,
    salt_a INT NOT NULL,
    salt_b INT NOT NULL,
    screenname VARCHAR(64) NOT NULL,
    image_path VARCHAR(128) NOT NULL,
    bio VARCHAR(128) NOT NULL,
    unique_id VARCHAR(16) NOT NULL
);

-- create the file_data table
/*
CREATE TABLE file_data(
    email VARCHAR(64) NOT NULL,
    file_name VARCHAR(64) NOT NULL,
    content VARCHAR(65365) NOT NULL,
    CONSTRAINT `fk_email_one`
        FOREIGN KEY (email) REFERENCES credentials (email)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
);
*/

-- create the posts table
CREATE TABLE post(
    email VARCHAR(64) NOT NULL,
    post_timestamp TIMESTAMP NOT NULL,
    post_image_path VARCHAR(128) NOT NULL,
    post_description VARCHAR(256) NOT NULL,
    PRIMARY KEY (email, post_timestamp),
    CONSTRAINT `fk_email_two`
        FOREIGN KEY (email) REFERENCES credentials (email)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
);

-- create the folowing table
--      email -> current user
--      folowing_user -> all users the current user is following
CREATE TABLE follow(
    email VARCHAR(64) NOT NULL,
    following_user VARCHAR(64) NOT NULL,
    CONSTRAINT `fk_email_three`
        FOREIGN KEY (email) REFERENCES credentials (email)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
);

-- create master login user and grant all permissions
CREATE USER 'admin'@'localhost' IDENTIFIED BY 'admin';
GRANT ALL ON chirper_db.credentials TO 'admin'@'localhost';
GRANT ALL ON chirper_db.file_data TO 'admin'@'localhost';






-- common commands

-- mysql -u root –p
-- `enter`
USE chirper_db;
SHOW TABLES;
DESCRIBE [tablename];
SELECT * FROM [tablename];
SELECT email FROM credentials WHERE email = "[email]";
INSERT INTO credentials VALUES(?, ?, ?, ?, ?, ?, ?, ?);
UPDATE credentials SET screenname = ?, image_path = ?, bio = ? WHERE email = ?;
DELETE FROM [tablename] WHERE [columnname] = "";

INSERT INTO post(email, post_image_path, post_description) VALUES("zanagen@yahoo.com", "uploads/cat.png", "A cat");