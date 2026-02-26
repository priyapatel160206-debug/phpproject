<?php

$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

include('header.php');
if(!isset($_SESSION['User_id']))
{
    header("location:login.php");
    exit;
}
$User_id=$_SESSION['User_id'];
//fetch 
$result=mysqli_query($conn,"SELECT * FROM flower_shop");

//wishlist
if(isset($_POST['add_to_wishlist']))
{
    $Flower_id=$_POST['Flower_id'];
    $check=mysqli_query($conn,"SELECT*FROM wishlist WHERE User_id='$User_id' AND Flower_id='$Flower_id'");
    if(mysqli_num_rows($check)==0)
    {
        mysqli_query($conn,"INSERT INTO wishlist(User_id,Flower_id,Added_at) VALUES ('$User_id','$Flower_id',NOW())");
    }
   echo "<script>alert('ADD TO WISHLIST');
                  window.location='wishlist.php';</script>";
    exit;
}

//cart

if(isset($_POST['add_to_cart']))
{
    $Flower_id=$_POST['Flower_id'];
    $check=mysqli_query($conn,"SELECT*FROM cart WHERE User_id='$User_id' AND Flower_id='$Flower_id'");
    if(mysqli_num_rows($check)==0)
    {
        mysqli_query($conn,"INSERT INTO cart (User_id,Flower_id,Quantity,Added_at) VALUES ('$User_id','$Flower_id',1,NOW())");
    }
   echo "<script>alert('ADD TO CART');
                  window.location='cart.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Flower Shop</title>
<style>
        body { font-family: Arial, sans-serif; }
        .product-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .product {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            width: 245px;
        }
        .product img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
        .price {
            background: #ff007f;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }
       
        .btn {
            display: block;
            width: 100%;
            margin: 5px 0;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .desc
        {
            font-size:14px;
            font-family:cursive;
        }
        a
        {
            text-decoration:none;
        }
        .wishlist 
        { 
            background: orange; 
            color: white; 
        }
        .cart { background: #ff007f; color: white; }
    </style>
</head>
<body>
<h1 style="color: rgba(36, 9, 172, 1);text-align:center;">FLOWERS</center></h1>
<div class="product-container">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product">
        <div class="price">₹<?php echo $row['Price']; ?>/-</div>
        <a href="flower_view.php ? Flower_id=<?php echo $row['Flower_id'];?>"><img src="uploads/<?php echo $row['Images']; ?>" alt="<?php echo $row['Flower_Name']; ?>"></a>
        <h3><?php echo $row['Flower_Name']; ?></h3>
        <form action="flowers.php" method="post">
            <input type="hidden" name="Flower_id" value="<?php echo $row['Flower_id']; ?>">
            <button type="submit" name="add_to_wishlist" class="btn wishlist">ADD TO WISHLIST</button>
        </form>
        <form action="flowers.php" method="post">
            <input type="hidden" name="Flower_id" value="<?php echo $row['Flower_id']; ?>">
            <button type="submit" name="add_to_cart" class="btn cart">ADD TO CART</button>
        </form>
    </div>
<?php } ?>
</div>
</body>
</html>
<?php include('footer.php'); ?>