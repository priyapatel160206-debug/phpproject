<?php
include('db.php');

// --- Update order status ---
if (isset($_POST['update_status'])) {
    $Order_id = $_POST['Order_id'];
    $Status = $_POST['Status'];
    mysqli_query($conn, "UPDATE orders SET Status='$Status' WHERE Oid='$Order_id'");
    header("location:manage_orders.php");
    exit;
}

// --- Fetch all orders with user + flower details ---
$sql = "SELECT o.Oid, o.Quantity, o.Total_price, o.Status, o.Created_at,
               u.Username, f.Flower_Name, f.Images
        FROM orders o
        JOIN registration u ON o.User_id = u.User_id
        JOIN flower_shop f ON o.Flower_id = f.Flower_id
        ORDER BY o.Created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<html>

<head>
    <title>MANAGE ORDERS</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin: 20px 0;
        }

        table {
            width: 95%;
            margin: auto;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #ff007f;
            color: white;
        }

        select {
            padding: 5px;
            border-radius: 5px;
        }

        button {
            padding: 5px 10px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .status {
            font-weight: bold;
        }

        .pending {
            color: orange;
        }

        .shipped {
            color: blue;
        }

        .delivered {
            color: green;
        }

        .cancelled {
            color: red;
        }
    </style>
</head>

<body>
    <?php include('admin_header.php'); ?>
    <h1 style="color: rgba(37, 11, 170, 1);">MANAGE ORDERS</h1>
    <table>
        <tr>
            <th>ORDER ID</th>
            <th>USER</th>
            <th>FLOWER</th>
            <th>IMAGE</th>
            <th>QUANTITY</th>
            <th>TOTAL PRICE</th>
            <th>STATUS</th>
            <th>PLACED ON</th>
            <th>ACTION</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['Oid']; ?></td>
                <td><?php echo $row['Username']; ?></td>
                <td><?php echo $row['Flower_Name']; ?></td>
                <td><img src="uploads/<?php echo $row['Images']; ?>" alt=""></td>
                <td><?php echo $row['Quantity']; ?></td>
                <td>₹<?php echo $row['Total_price']; ?>/-</td>
                <td class="status <?php echo strtolower($row['Status']); ?>">
                    <?php echo ucfirst($row['Status']); ?>
                </td>
                <td><?php echo $row['Created_at']; ?></td>
                <td>
                    <?php
                    $currentStatus = strtolower($row['Status']);
                    $disabled = ($currentStatus == "delivered") ? "disabled" : "";
                    ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="Order_id" value="<?php echo $row['Oid']; ?>">
                        <select name="Status" <?= $disabled; ?>>
                            <option value="pending" <?= ($currentStatus == "pending") ? "selected" : ""; ?>>Pending</option>
                            <option value="shipped" <?= ($currentStatus == "shipped") ? "selected" : ""; ?>>Shipped</option>
                            <option value="delivered" <?= ($currentStatus == "delivered") ? "selected" : ""; ?>>Delivered</option>
                            <option value="cancelled" <?= ($currentStatus == "cancelled") ? "selected" : ""; ?>>Cancelled</option>
                        </select>

                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>