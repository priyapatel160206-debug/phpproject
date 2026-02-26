<?php
include('db.php');

if(isset($_POST['registration']))
{
    // Backend Validation
    $User_id = trim($_POST['User_id']);
    $Username = trim($_POST['Username']);
    $Email = trim($_POST['Email']);
    $Contact_no = trim($_POST['Contact_no']);
    $Address = trim($_POST['Address']);
    $Password = trim($_POST['Password']);

    $errors = [];

    // Username validation
    if (empty($Username) || !preg_match("/^[a-zA-Z ]+$/", $Username)) {
        $errors[] = "Username should only contain letters and spaces.";
    }

    // Email validation
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Contact number validation (10 digits)
    if (!preg_match("/^[0-9]{10}$/", $Contact_no)) {
        $errors[] = "Contact number must be exactly 10 digits.";
    }

    // Password validation (min 6 chars, at least one number)
    if (strlen($Password) < 6 || !preg_match("/[0-9]/", $Password)) {
        $errors[] = "Password must be at least 6 characters and contain at least one number.";
    }

    // If no errors, insert data
    if (empty($errors)) {
        $Password = password_hash($Password, PASSWORD_DEFAULT);

        $sql="INSERT INTO registration (User_id,Username,Email,Contact_no,Address,Password) 
              VALUES ('$User_id','$Username','$Email','$Contact_no','$Address','$Password')";

        if(mysqli_query($conn,$sql)) {
            echo "<script>alert('Registration successful!');
                  window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        foreach ($errors as $err) {
            echo "<script>alert('$err');</script>";
        }
    }
}
?>
<html>
<head><title>REGISTRATION</title>
<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background:#e9f5ff;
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
    button{
        background: #007bff;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        border-radius: 6px;
        cursor: pointer;
    }
    button:hover{
        background: #0056b3;
    }
    a{
        color: #0056b3;
        text-decoration: none;
    }
    .error{
        color: red;
        font-size: 12px;
    }
</style>

<!-- ✅ Frontend Validation (JavaScript) -->
<script>
    function validateForm() {
        let username = document.forms["regForm"]["Username"].value.trim();
        let email = document.forms["regForm"]["Email"].value.trim();
        let contact = document.forms["regForm"]["Contact_no"].value.trim();
        let password = document.forms["regForm"]["Password"].value.trim();

        let namePattern = /^[a-zA-Z ]+$/;
        let contactPattern = /^[0-9]{10}$/;

        if (!namePattern.test(username)) {
            alert("Username should contain only letters and spaces.");
            return false;
        }
        if (!email.includes("@") || !email.includes(".")) {
            alert("Please enter a valid email.");
            return false;
        }
        if (!contactPattern.test(contact)) {
            alert("Contact number must be exactly 10 digits.");
            return false;
        }
        if (password.length < 6 || !/\d/.test(password)) {
            alert("Password must be at least 6 characters and contain at least one number.");
            return false;
        }
        return true;
    }
</script>
</head>
<body>
    
<div>
    <form method="POST" name="regForm" onsubmit="return validateForm();">
        <h2>Registration</h2>
        <input type="hidden" name="User_id"><br>
        Username:
        <input type="text" name="Username" placeholder="Enter your name" required><br>
        Email:
        <input type="email" name="Email" placeholder="Enter your email" required><br>
        Contact_no:
        <input type="text" name="Contact_no" placeholder="Enter contact number" maxlength="10" required><br>
        Address:
        <input type="text" name="Address" placeholder="Enter your address"><br>
        Password:
        <input type="password" name="Password" placeholder="Enter your password" required><br>
        <button type="submit" name="registration">REGISTER</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>