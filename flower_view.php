<?php
include('header.php');
include('db.php');
$Flower_id=intval($_GET['Flower_id']);
//fetch
$sql="SELECT * FROM flower_shop WHERE Flower_id='$Flower_id'";
$result=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOWER DETAILS</title>
    <style>
        h2
        {
            text-align:center;
            color:rgba(64,20,223,1);
        }
        h3
        {
            color:rgba(189,15,178,1);
        }
        body
        {
            background-color:#fff;
        }
        .flower-card
        {
            border:1px solid #ddd;
            padding:10px;
            margin:10px;
            width:255px;
            text-align:center;
            background-color:#e7e8d5ff;
        }
        .flower-card img
        {
            width: 200px;
            height:190px;
            object-fit:cover;
        }
        .flowers-link
        {
            margin-top:10px;
            font-size:14px;
        }
        .flowers-link a
        {
            color:#ff4081;
            text-decoration:none;
        }
    </style>
</head>
<body>
    <h2>FLOWER INFORMATION</h2>
    <?php while($row=mysqli_fetch_assoc($result)) { ?>
        <center>
            <div class="flower-card">
                <img src="uploads/<?php echo $row['Images']; ?>" alt="<?php echo $row['Flower_Name']; ?>">
                <h3><?php echo $row['Flower_Name']; ?></h3>
                <p><b>Price:</b>Rs<?php echo $row['Price']; ?></p>
                <p><?php echo $row['Descriptions']; ?></p>
                <div class="flowers-link">
                    <strong>BCAK TO FLOWERS PAGE?</strong><a href="flowers.php">FLOWERS</a>
                </div>
            </div>
        </center>
    <?php } ?>

</body>
</html>