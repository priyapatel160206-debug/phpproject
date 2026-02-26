<?php
$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//fetch messages
$result = mysqli_query($conn, "SELECT * FROM contactus");

//deleted message
if(isset($_GET['Id'])){
    $Id=intval($_GET['Id']);
    $sql="DELETE FROM contactus WHERE Id=$Id";
    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Message deleted successfully!!');
        window.location.href='message.php';</script>"; 
    }else{
        echo"Error deleting record:".mysqli_error($conn);
    }
}
?>
<html>
<head>
  <title>Records</title>
  <style>
    table, th, td { 
            border: 1px solid #130202ff; 
        }
        th, td { 
            padding: 10px; 
            text-align: center; 
        }
        th { 
            background: #bb3985ff; 
            color: white; 
        }
        a { 
            text-decoration: none; 
            color: #007bff; 
        }
        a:hover { 
            text-decoration: underline; 
        }
        </style>
    </style>
</head>
<body>
    <?php include('admin_header.php');?>
    <center>
    <h2><span style="color: rgba(31, 6, 156, 1);">USER MESSAGES</span></h2>
    <table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Ph_no</th>
        <th>Message</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['Id'] ?></td>
        <td><?= $row['Name'] ?></td>
        <td><?= $row['Email'] ?></td>
        <td><?= $row['Number'] ?></td>
        <td><?= $row['Message'] ?></td>
        <td> 
            <a href="message.php?Id=<?php echo $row['Id']; ?>" onclick="return confirm('Are you sure you want to delete this message?');">Delete</a>
        </td>
    </tr>
<?php } ?>
</table>
    </center>
</body>
</html>

