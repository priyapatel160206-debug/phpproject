<?php
$conn = mysqli_connect("localhost","root","","project");


$result = mysqli_query($conn,"SELECT * FROM registration");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        table
        {
            width:80%;
            margin:auto;
            border-collapse:collapse;
        }
        th,td
        {
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }
        th
        {
            background:#ff007f;
            color:white;
        }
    </style>
</head>
<body>
    <?php include('admin_header.php'); ?>
    <h1 style="color: rgba(39, 13, 173, 1);text-align:center">MANAGE USERS</h1>
    <table>
        <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Email</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['User_id']; ?></td>
            <td><?php echo $row['Username']; ?></td>
            <td><?php echo $row['Email']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>