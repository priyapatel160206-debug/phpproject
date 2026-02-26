<?php
include('header.php');
$conn = mysqli_connect("localhost", "root", "", "project");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

if (!isset($_SESSION['User_id'])) {
    header("location:login.php");
    exit;
}
$User_id = $_SESSION['User_id'];

// Fetch user orders with flower details
$sql = "SELECT o.Oid, o.Quantity, o.Total_price, o.Status, o.Created_at, 
               f.Flower_Name, f.Images 
        FROM orders o
        JOIN flower_shop f ON o.Flower_id = f.Flower_id
        WHERE o.User_id='$User_id'
        ORDER BY o.Created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<style>
    body 
    { 
        font-family: Arial; 
    }
    table 
    {
         width: 100%; 
         border-collapse: 
         collapse; margin-top:20px; 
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
    .status { font-weight: bold; }
    .pending { color: orange; }
    .shipped { color: blue; }
    .delivered { color: green; }
    .cancelled { color: red; }
</style>
</head>
<body>
<h1><center>My Orders</center></h1>

<?php if(mysqli_num_rows($result) > 0) { ?>
<table>
<tr>
    <th>Order ID</th>
    <th>Image</th>
    <th>Flower</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Ordered At</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['Oid']; ?></td>
    <td><img src="uploads/<?php echo $row['Images']; ?>" alt=""></td>
    <td><?php echo $row['Flower_Name']; ?></td>
    <td><?php echo $row['Quantity']; ?></td>
    <td>₹<?php echo $row['Total_price']; ?>/-</td>
    <td class="status 
        <?php echo strtolower($row['Status']); ?>">
        <?php echo $row['Status']; ?>
    </td>
    <td><?php echo $row['Created_at']; ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<h3 style='color:gray'>You have no orders yet!</h3>"; } ?>
<p><center>BACK TO SHOP? <a href="flowers.php">FLOWERS</a><center></p>
</body>
</html>