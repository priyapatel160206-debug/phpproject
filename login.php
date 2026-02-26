<?php
session_start();
include('db.php');

if(isset($_POST['login']))
{
    $Email=$_POST['Email'];
    $Password=$_POST['Password'];

    $sql="SELECT * FROM registration WHERE Email='$Email'";
    $result=mysqli_query($conn,$sql);
    $user=mysqli_fetch_assoc($result);

    if($user && password_verify($Password,$user['Password']))
    {
		$_SESSION['User_id']=$user['User_id'];
        $_SESSION['Username']=$user['Username'];
		echo '<script>alert("LOGIN SUCCESSFULL")</script>';
        header("Location:flowers.php");
        exit();
    }
    else
    {
        echo'<script>alert("invalid email or password")</script>';
    }
}
?>
<html>
<head>
<title>LOGIN</title>
<style>
body
{
	font-family: Arial, Helvetica, sans-serif;
	background: #e9f5ff;
	display: flex;
	height: 100vh;
	justify-content: center;
	align-items: center;
}
div{
	background: white;
	padding: 25px;
	border-radius: 10px;
	box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
	width: 300px;
	text-align: center;
}
h2{
	margin-bottom: 20px;
	color: #333;
}
input{
	width: 90%;
	padding: 8px;
	margin: 8px 0;
	border: 1px solid black;
	border-radius: 6px;
}
button
{
	background: #28a745;
	color: white;
	border: none;
	padding: 10px;
	width: 100%;
	border-radius: 6px;
	cursor: pointer;
}
button:hover
{
	background: #218838;
}
a
{
	color: #007bff;
	text-decoration: none;
}
</style>
<body>
<div>
    <form method="POST">
        <h2 style="text-align:center;color:rgba(175, 12, 12, 1);">Login</h2>
        Email:
        <input type="email" name="Email" required><br>
        Password:
        <input type="password" name="Password" required><br>
        <button type="submit" name="login">login</button>
    </form>
    <p>DON'T HAVE ACCOUNT? <a href="register.php">register</a></p>
</div>
</body>
</html>
