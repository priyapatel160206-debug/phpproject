<?php 
include('header.php');
include('db.php');
?>

<?php
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit']))
{
    // Backend Validation
    $Name = trim($_POST['Name']);
    $Email = trim($_POST['Email']);
    $Number = trim($_POST['Number']);
    $Message = trim($_POST['Message']);

    $errors = [];

    if (empty($Name) || !preg_match("/^[a-zA-Z ]*$/",$Name)) {
        $errors[] = "Name should only contain letters and spaces.";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (!preg_match("/^[0-9]{10}$/", $Number)) {
        $errors[] = "Number must be exactly 10 digits.";
    }

    if (strlen($Message) < 5) {
        $errors[] = "Message should be at least 5 characters long.";
    }

    if (empty($errors)) {
        $query="INSERT INTO contactus(Name,Email,Number,Message) VALUES ('$Name','$Email','$Number','$Message')";
        if (mysqli_query($conn,$query)) {
            echo "<script>alert('Your message was sent successfully!');</script>";
        } else {
            echo '<script>alert("Something Went Wrong. Please try again")</script>';
        }
    } else {
        foreach($errors as $err){
            echo "<script>alert('$err');</script>";
        }
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Flower Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: lightyellow;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 30px;
            margin-bottom:40px;
        }
        .contact-box {
            width: 400px;
            background: #fff;
            border: 1px solid #ccc;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .contact-box h2 {
            margin-bottom: 15px;
            color: #444;
        }
        .contact-box input, 
        .contact-box textarea {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #aaa;
            border-radius: 5px;
        }
        .contact-box textarea {
            height: 100px;
            resize: none;
        }
        .contact-box button {
            width: 95%;
            padding: 12px;
            background: #ff3399;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .contact-box button:hover {
            background: #e60073;
        }
    </style>

    <!-- ✅ JavaScript Frontend Validation -->
    <script>
        function validateForm() {
            let name = document.forms["contactForm"]["Name"].value.trim();
            let email = document.forms["contactForm"]["Email"].value.trim();
            let number = document.forms["contactForm"]["Number"].value.trim();
            let message = document.forms["contactForm"]["Message"].value.trim();

            let namePattern = /^[a-zA-Z ]+$/;
            let numberPattern = /^[0-9]{10}$/;

            if (!namePattern.test(name)) {
                alert("Name should contain only letters and spaces.");
                return false;
            }
            if (email == "" || !email.includes("@")) {
                alert("Please enter a valid email.");
                return false;
            }
            if (!numberPattern.test(number)) {
                alert("Number must be 10 digits.");
                return false;
            }
            if (message.length < 5) {
                alert("Message must be at least 5 characters.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

    <div class="container">
        <div class="contact-box">
            <h2>SEND US MESSAGE!</h2>
            <form name="contactForm" action="" method="POST" onsubmit="return validateForm();">
                <input type="text" name="Name" placeholder="Enter your name" required>
                <input type="email" name="Email" placeholder="Enter your email" required>
                <input type="text" name="Number" placeholder="Enter your number" required maxlength="10">
                <textarea name="Message" placeholder="Enter your message" required></textarea>
                <button type="submit" name="submit">Send Message</button>
            </form>
        </div>
    </div>

</body>
</html>
<?php include 'footer.php';?>