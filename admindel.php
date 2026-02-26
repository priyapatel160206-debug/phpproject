<?php
$conn = mysqli_connect("localhost", "root", "", "db1");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['id'])){
    $id=intval($_POST['id']);
    $sql="DELETE FROM admin WHERE id=$id";
    if(mysqli_query($conn,$sql)){
        header("Location: user.php");
        exit();
    }else{
        echo"error deleting record: ".mysqli_error($conn);
    }
}
?>