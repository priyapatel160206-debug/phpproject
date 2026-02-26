<?php
include('header.php');

$conn = mysqli_connect("localhost", "root", "", "project");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

if (!isset($_SESSION['User_id'])) {
    header("location:login.php");
    exit;
}
$User_id = $_SESSION['User_id'];

// Remove from wishlist
if (isset($_POST['remove_wishlist'])) {
    $Wid = $_POST['Wid'];
    mysqli_query($conn, "DELETE FROM wishlist WHERE Wid='$Wid' AND User_id='$User_id'");
    echo "<script>alert('REMOVE FROM WISHLIST');
                  window.location='wishlist.php';</script>";
}

// Fetch wishlist items with flower details
$sql = "SELECT w.Wid, f.Flower_Name, f.Price, f.Images, f.Descriptions, w.Added_at 
        FROM wishlist w 
        JOIN flower_shop f ON w.Flower_id = f.Flower_id 
        WHERE w.User_id='$User_id'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Wishlist</title>
<style>
    body 
    { 
        font-family: Arial; 
    }
    .product-container 
    { 
        display: flex; 
        gap: 20px; 
        flex-wrap: wrap; 
    }
    .product 
    { 
        border: 1px solid #ddd; 
        padding: 15px; 
        border-radius: 10px; 
        width: 250px; 
        text-align: center; }
    img 
    { 
        width:200px; 
        height:200px; 
        object-fit:cover; 
        border-radius:8px; 
    }
    .btn 
    { 
        margin-top:10px; 
        padding:10px; 
        border:none; 
        border-radius:5px; 
        cursor:pointer; 
    }
    .remove 
    { 
        background:red; 
        color:white; 
    }
</style>
</head>
<body>
<h1><center>My Wishlist</center></h1>
<div class="product-container">
<?php if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="product">
            <img src="uploads/<?php echo $row['Images']; ?>" alt="">
            <h3><?php echo $row['Flower_Name']; ?></h3>
            <p>₹<?php echo $row['Price']; ?>/-</p>
            <p><?php echo $row['Descriptions']; ?></p>
            <form method="post">
                <input type="hidden" name="Wid" value="<?php echo $row['Wid']; ?>">
                <button type="submit" name="remove_wishlist" class="btn remove">Remove</button>
            </form>
        </div>
<?php } } else { echo "<h3 style='color:gray'>Your wishlist is empty!</h3>"; } ?>
</div>
<p><center>BACK TO SHOP? <a href="flowers.php">FLOWERS</a><center></p>
</body>
</html>