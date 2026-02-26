<?php
include('header.php');
$conn = mysqli_connect("localhost", "root", "", "project");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

if (!isset($_SESSION['User_id'])) {
    header("location:login.php");
    exit;
}
$User_id = $_SESSION['User_id'];

// ---------------- Remove from cart ----------------
if (isset($_POST['remove_cart'])) {
    $Cid = $_POST['Cid'];
    mysqli_query($conn, "DELETE FROM cart WHERE Cid='$Cid' AND User_id='$User_id'");
    echo "<script>alert('REMOVE FROM CART');
                  window.location='cart.php';</script>";
}

// ---------------- Update quantity ----------------
if (isset($_POST['update_qty'])) {
    $Cid = $_POST['Cid'];
    $qty = $_POST['Quantity'];
    mysqli_query($conn, "UPDATE cart SET Quantity='$qty' WHERE Cid='$Cid' AND User_id='$User_id'");
}

// ---------------- Place Order ----------------
if (isset($_POST['place_order'])) {
    $cart_sql = "SELECT c.Cid, f.Flower_id, f.Price, c.Quantity 
                 FROM cart c 
                 JOIN flower_shop f ON c.Flower_id=f.Flower_id 
                 WHERE c.User_id='$User_id'";
    $cart_result = mysqli_query($conn, $cart_sql);

    if (mysqli_num_rows($cart_result) > 0) {
        while ($row = mysqli_fetch_assoc($cart_result)) {
            $fid   = $row['Flower_id'];
            $qty   = $row['Quantity'];
            $price = $row['Price'] * $qty;

            mysqli_query($conn, "INSERT INTO orders (User_id, Flower_id, Quantity, Total_price, Status, Created_at) 
                                 VALUES ('$User_id', '$fid', '$qty', '$price', 'Pending', NOW())");
        }

        // clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE User_id='$User_id'");

       echo "<script>alert('YOUR ORDER PLACED');
                  window.location='cart.php';</script>";
        exit;
    }
}

// ---------------- Fetch cart items ----------------
$sql = "SELECT c.Cid, f.Flower_Name, f.Price, f.Images, f.Descriptions, c.Quantity 
        FROM cart c 
        JOIN flower_shop f ON c.Flower_id = f.Flower_id 
        WHERE c.User_id='$User_id'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>
<style>
    body 
    { 
        font-family: Arial; 
    }
    table 
    { 
        width: 100%; 
        border-collapse: collapse; 
        margin-top:20px; 
    }
    th, td 
    { 
        padding: 12px; 
        border: 1px solid #ddd; 
        text-align: center; 
    }
    img 
    { 
        width:100px; 
        height:100px; 
        object-fit:cover; 
        border-radius:8px; 
    }
    .btn 
    { 
        padding:8px 12px; 
        border:none; 
        border-radius:5px; 
        cursor:pointer; 
    }
    .remove 
    { 
        background:red; 
        color:white; 
    }
    .update 
    { 
        background:green; 
        color:white; 
    }
    .order 
    { 
        background:blue; 
        color:white; 
        font-size:16px; 
        padding:10px 20px; 
    }
</style>
</head>
<body>
<h1><center>My Cart</center></h1>

<?php if(mysqli_num_rows($result) > 0) { ?>
<table>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>
<?php 
$grand_total = 0;
while($row = mysqli_fetch_assoc($result)) { 
    $total = $row['Price'] * $row['Quantity'];
    $grand_total += $total;
?>
<tr>
    <td><img src="uploads/<?php echo $row['Images']; ?>" alt=""></td>
    <td><?php echo $row['Flower_Name']; ?></td>
    <td>₹<?php echo $row['Price']; ?>/-</td>
    <td>
        <form method="post" style="display:inline-block">
            <input type="hidden" name="Cid" value="<?php echo $row['Cid']; ?>">
            <input type="number" name="Quantity" value="<?php echo $row['Quantity']; ?>" min="1" style="width:60px;">
            <button type="submit" name="update_qty" class="btn update">Update</button>
        </form>
    </td>
    <td>₹<?php echo $total; ?>/-</td>
    <td>
        <form method="post">
            <input type="hidden" name="Cid" value="<?php echo $row['Cid']; ?>">
            <button type="submit" name="remove_cart" class="btn remove">Remove</button>
        </form>
    </td>
</tr>
<?php } ?>
<tr>
    <td colspan="4"><b>Grand Total</b></td>
    <td colspan="2"><b>₹<?php echo $grand_total; ?>/-</b></td>
</tr>
<tr>
    <td colspan="6" style="text-align:right;">
        <form method="post">
            <button type="submit" name="place_order" class="btn order">Place Order</button>
        </form>
    </td>
    <p><b><center>VIEW YOUR ORDER HISTORY HERE <a href='orders.php' style='text-decoration:none';>HISTORY</a></p>
</tr>
</table>

<?php } else { echo "<h3 style='color:gray';><center>Your cart is empty!</center></h3>
                    <p><b><center>VIEW YOUR ORDER HISTORY HERE <a href='orders.php' style='text-decoration:none';>HISTORY</a></p>"; } ?>
<p><center>BACK TO SHOP? <a href="flowers.php">FLOWERS</a><center></p>
</body>
</html>