<?php
session_start();
include('db.php');
$wishlist_count=0;
$cart_count=0;
if(isset($_SESSION['User_id']))
{
    $User_id=$_SESSION['User_id'];
    $wishlist_count_result=mysqli_query($conn,"SELECT COUNT(*) as total FROM wishlist WHERE User_id='$User_id'");
    $wishlist_count=mysqli_fetch_assoc($wishlist_count_result)['total'];

    $cart_count_result=mysqli_query($conn,"SELECT COUNT(*) as total FROM cart WHERE User_id='$User_id'");
    $cart_count=mysqli_fetch_assoc($cart_count_result)['total'];
}
?>
<html>
    <head>
        <title>header</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    </head>
    <body>  
        <header class="header">
            <div class="flex">
                <a href="#" class="logo">🌸FLOWER SHOP</a>
                <nav class="navbar">
                    <ul>
                        <li><a href="home.php">HOME</a></li>
                        <li><a href="flowers.php">FLOWERS</a>
                        </li>
                        <li><a href="aboutus.php">ABOUT US</a></li>
                        <li><a href="contactus.php">CONTACT US</a></li>
                        <li><a href="admin_login.php">ADMIN</a></li>
                        <li><a href="#">ACCOUNT</a>
                            <ul>
                                <li><a href="login.php">LOGIN</a></li>
                                <li><a href="register.php">REGISTRATION</a></li>
                                <li><a href="logout.php">LOG OUT</a></li>
                            </ul>
                        </li>       
                    </ul>
                </nav>

                <div class="icon">
                    <a href="wishlist.php"><i class="fa-solid fa-heart"></i><span>(<?php echo $wishlist_count; ?>)</span></a>
                    <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i><span>(<?php echo $cart_count; ?>)</span></a>
                </div>
            </div>
        </header>
    </body>
</html>
