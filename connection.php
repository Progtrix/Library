<?php
    $host = "db";
    $username = "biblioteka_user";
    $password = "biblioteka_pass";
    $database = "biblioteka";

    $connection = mysqli_connect($host, $username, $password, $database);

    if (!$connection)
        die("connection failed ". mysqli_connect_error());
    //echo "<script>console.log('connection established')</script>";
?>