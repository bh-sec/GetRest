<?php
    $servername = "localhost";
    $username = "root";
    $password = 'YOUR_PASSWORD_HERE';
    $database = "Furniture";

    $conn = mysqli_connect($servername , $username , $password , $database);
    if(!$conn)
    {
        die ("Connection failed : " . mysqli_connect_error());
    }

?>