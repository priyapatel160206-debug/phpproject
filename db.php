<?php
    $host="localhost";
    $username="root";
    $password="";
    $dbname="project";

    $conn=mysqli_connect($host,$username,$password,$dbname);
    if(!$conn)
    {
        die("database not connected".mysqli_connect_error());
    }
?>