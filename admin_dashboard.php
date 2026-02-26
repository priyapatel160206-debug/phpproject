<?php
$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// fetch total pending payments
$pending_query=mysqli_query($conn,"SELECT SUM(Total_price) AS total_pending FROM orders where Status='pending'");
$pending_row=mysqli_fetch_assoc($pending_query);
$total_pending=$pending_row['total_pending'] ?? 0;


//fetch total orders
$orders_query=mysqli_query($conn,"SELECT COUNT(*) AS total_orders FROM orders");
$orders_row=mysqli_fetch_assoc($orders_query);
$total_orders=$orders_row['total_orders'] ?? 0;

//fetch total products
$products_query=mysqli_query($conn,"SELECT COUNT(*) AS total_products FROM flower_shop");
$products_row=mysqli_fetch_assoc($products_query);
$total_products=$products_row['total_products'] ?? 0;

//fetch normal user
$users_query=mysqli_query($conn,"SELECT COUNT(*) AS normal_users FROM registration");
$users_row=mysqli_fetch_assoc($users_query);
$normal_users=$users_row['normal_users'] ?? 0;

// fecth admin user
$admin_query=mysqli_query($conn,"SELECT COUNT(*) AS admin_users FROM admin");
$admin_row=mysqli_fetch_assoc($admin_query);
$admin_users=$admin_row['admin_users'] ?? 0;



//fetch message
$message_query=mysqli_query($conn,"SELECT COUNT(*) AS new_messages FROM contactus");
$message_row=mysqli_fetch_assoc($message_query);
$new_messages=$message_row['new_messages'] ?? 0;

?>
<html>
    <head>
    <title>Admin Panel</title>
    <style> 
        .dashboard {
            padding: 20px;
        }
        .dashboard h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(2 , 50%);
            gap: 30px;
            
        }
        .card {
            background: lightblue;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
			border:5px blue;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        .card h2 {
            margin: 0;
            font-size: 24px;
            color: #181515ff;
        }
        .card p {
            margin-top: 10px;
            color: #252525ff;
        }
    </style>
</head>
<body>
    <?php include('admin_header.php'); ?>
    <div class="dashboard">
        <h1>DASHBOARD</h1>
        <div class="cards">
            <div class="card">
                <h2>₹<?php echo $total_pending; ?>/-</h2>
                <p>total pendings</p>
            </div>
            
            <div class="card">
                <h2><?php echo $total_orders; ?></h2>
                <p>orders placed</p>
            </div>
            <div class="card">
                <h2><?php echo $total_products; ?></h2>
                <p>products added</p>
            </div>
            <div class="card">
                <h2><?php echo $normal_users; ?></h2>
                <p>normal users</p>
            </div>
            <div class="card">
                <h2><?php echo $admin_users; ?></h2>
                <p>admin users</p>
            </div>
            
            <div class="card">
                <h2><?php echo $new_messages; ?></h2>
                <p>messages</p>
            </div>
        </div>
    </div>
</body>
</html>