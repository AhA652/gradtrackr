<?php

    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "gradtrackr_db";
    $port = 3308; // Configured to match your local MySQL port configuration

    $conn = new mysqli($host, $username, $password, $dbname, $port);

    if ($conn->connect_error) {
        echo json_encode(["status" => "error", "message" => "Database link broke: " . $conn->connect_error]);
        exit;
    }

?>