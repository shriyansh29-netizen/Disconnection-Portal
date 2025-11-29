<?php

    $SERVERNAME = "localhost";  // Database host
    $USERNAME = "root";         // Database username
    $PASSWORD = "";             // Database password
    $DBNAME = "DISCPORT";  // Database name

    // Create connection
    $conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DBNAME);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    else {
       // echo "Connected successfully<br>";
    }
?>      
