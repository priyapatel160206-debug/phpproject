<?php
session_start();
if(!isset($_SESSION['admin']))
{
    header("location:admin_login.php");
    exit;
}
$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<html>
    <head>
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; 
			padding: 0;
        
        }
        .navbar {
            background:rgba(210, 93, 177, 1);
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 {
            color: white;
            margin: 0;
        }
        .navbar ul {
            list-style: none;
            margin: 0; padding: 0;
            display: flex;
            gap: 20px;
        }
        .navbar ul li {
            display: inline;
        }
        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
    <body>
        <div class="navbar">
            <h2>Admin<span style="color: rgba(15, 4, 67, 1);">Panel</span></h2>
            <ul>
                <li><a href="admin_dashboard.php">DASHBOARD</a></li>
                <li><a href="manage_flowers.php">MANAGE_FLOWERS</a></li>
                <li><a href="manage_orders.php">MANAGE_ORDERS</a></li>
                <li><a href="message.php">MESSAGES</a></li>
                <li><a href="manage_users.php">USERS</a></li>
                <li><a href="admin_logout.php">LOGOUT</a></li>
            </ul>
        </div>
    </body>
</html>