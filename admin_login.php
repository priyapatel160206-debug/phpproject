<?php
session_start();    
include('db.php');
if(isset($_POST['login']))
{
    $Username=$_POST['Username'];
    $Password=md5($_POST['Password']);

    $result=mysqli_query($conn,"SELECT * FROM admin WHERE Username='$Username' AND Password='$Password'");
    if(mysqli_num_rows($result)==1)
    {
        $_SESSION['admin']=$Username;
        header("location:admin_dashboard.php");
        exit;
    }
    else
    {
        $error="invalid username or password";
    }
}
?>
<html>
    <head>
        <title>admin login</title>
        <style>
            body
            {
                font-family:arial;
                background:#f2f2f2;
            }
            .login-box
            {
                width:300px;
                margin:100px auto;
                padding:20px;
                background:white;
                box-shadow:0 0 10px rgba(0,0,0,0.3);
                border-radius:10px;

            }
            input
            {
                width:100%;
                padding:10px;
                margin:10px 0;
            }
            button
            {
                width:100%;
                padding:10px;
                background:#ff007f;
                color:white;
                border:none;
                border-radius:5px;
                cursor:pointer;
            }
            .error
            {
                color:red;
                text-align:center;
            }
            p
            {
                text-align:center;
            }
            a
            {
                text-decoration:none;
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2 style="text-align:center;color:rgba(171, 18, 23, 1);">SignIn Page</h2>
            <h2 style="text-align:center;color:rgba(20, 2, 2, 1);">Welcome to admin panel..</h2>
            <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
            <form method="post">
                <input type="text" name="Username" required>
                <input type="password" name="Password" required>
                <button type="submit" name="login">login</button>
                <p><a href="index.php">BACK TO FLOWER SHOP</a><p>
            </form>
        </div>
    </body>
</html>
