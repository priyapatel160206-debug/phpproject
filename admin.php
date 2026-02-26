<?php
// --- Example values (later you can fetch from MySQL) ---
$total_pending =756;
$total_completed = 799;
$total_orders    = 3;
$total_products  = 9;
$normal_users    = 3;
$admin_users     = 2;
$total_accounts  = 5;
$new_messages    = 2;
?>


<html>
<head>
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; 
			padding: 0;
            background: lightblue;
        }
        .navbar {
            background:rgba(210, 93, 177, 1);
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 {
            color: white;
            margin: 0;
        }
        .navbar ul {
            list-style: none;
            margin: 0; padding: 0;
            display: flex;
            gap: 20px;
        }
        .navbar ul li {
            display: inline;
        }
        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .dashboard {
            padding: 20px;
        }
        .dashboard h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .card {
            background: linen;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
			border:5px blue;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        .card h2 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .card p {
            margin-top: 10px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Admin<span style="color: rgba(15, 4, 67, 1);">Panel</span></h2>
        <ul>
            <li><a href="home.php">home</a></li>
            <li><a href="#">products</a></li>
            <li><a href="#">orders</a></li>
            <li><a href="user.php">users</a></li>
            
        </ul>
    </div>

    <div class="dashboard">
        <h1>DASHBOARD</h1>
        <div class="cards">
            <div class="card">
                <h2>₹<?php echo $total_pending; ?>/-</h2>
                <p>total pendings</p>
            </div>
            <div class="card">
                <h2>₹<?php echo $total_completed; ?>/-</h2>
                <p>completed payments</p>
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
                <h2><?php echo $total_accounts; ?></h2>
                <p>total accounts</p>
            </div>
            <div class="card">
                <h2><?php echo $new_messages; ?></h2>
                <p>new messages</p>
            </div>
        </div>
    </div>
<?php include 'footer.php'?>
</body>
</html>
