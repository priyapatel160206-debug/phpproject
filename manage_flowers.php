<?php
include('db.php');

// ADD FLOWER
if(isset($_POST['add']))
{
    $name=$_POST['name'];
    $price=$_POST['price'];
    $image=$_FILES['image']['name'];
    $image_tmp=$_FILES['image']['tmp_name'];
    $upload_dir="uploads/";
    $Descriptions=$_POST['Descriptions'];

    if(!is_dir($upload_dir))
    {
        mkdir($upload_dir,0777,true);
    }

    $target_file=$upload_dir.basename($image);
    if(move_uploaded_file($image_tmp,$target_file))
    {
        mysqli_query($conn,"INSERT INTO flower_shop(Flower_name,Price,Images,Descriptions) VALUES ('$name','$price','$image','$Descriptions')");
    }
    else
    {
        echo"<script>alert('image upload failed');</script>";
    }
    header("location:manage_flowers.php");
    exit;
}

// DELETE FLOWER
if(isset($_GET['delete']))
{   
    $id=$_GET['delete'];
    //delete image
    $res=mysqli_query($conn,"SELECT Images FROM flower_shop WHERE Flower_id='$id'");
    $row=mysqli_fetch_assoc($res);
    if($row && !empty($row['Images']) && file_exists("uploads/".$row['Images']))
    {
        unlink("uploads/".$row['Images']);
    }
    
    mysqli_query($conn,"DELETE FROM flower_shop WHERE Flower_id='$id'");
    header("location:manage_flowers.php");
    exit;
}

// EDIT FLOWER (Update)
$edit_data=null;
if(isset($_POST['update']))
{
    $Flower_id=$_POST['Flower_id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $Descriptions=$_POST['Descriptions'];

    if(!empty($_FILES['image']['name']))
    {
        $image=$_FILES['image']['name'];
        $image_tmp=$_FILES['image']['tmp_name'];
        $upload_dir="uploads/";
        $target_file=$upload_dir.basename($image);
        move_uploaded_file($image_tmp,$target_file);

        //delete old image
        $res=mysqli_query($conn,"SELECT Images FROM flower_shop WHERE Flower_id='$Flower_id'");
        $row=mysqli_fetch_assoc($res);
        if($row && file_exists("uploads/".$row['Images']))
        {
            unlink("uploads/".$row['Images']);
        }
        mysqli_query($conn,"UPDATE flower_shop SET Flower_Name='$name',Price='$price',Images='$image',Descriptions='$Descriptions' WHERE Flower_id='$Flower_id'");
    }
    else
    {
        mysqli_query($conn,"UPDATE flower_shop SET Flower_Name='$name',Price='$price',Descriptions='$Descriptions' WHERE Flower_id='$Flower_id'");
    }
    header("location:manage_flowers.php");
    exit;
}

// GET DATA FOR EDIT
if(isset($_GET['edit']))
{
    $Flower_id=$_GET['edit'];
    $res=mysqli_query($conn,"SELECT * FROM flower_shop WHERE Flower_id='$Flower_id'");
    $edit_data=mysqli_fetch_assoc($res);
}

$result=mysqli_query($conn,"SELECT * FROM flower_shop");
?>
<html>
    <head>
        <title>manage flowers</title>
        <style>
            table {
                width:80%;
                margin:auto;
                border-collapse:collapse;
            }
            th,td {
                border:1px solid #ddd;
                padding:10px;
                text-align:center;
            }
            th {
                background:#ff007f;
                color:white;
            }
            form {
                margin:20px auto;
                text-align:center;
            }
            input,button {
                padding:10px;
                margin:5px;
            }
            img {
                width:80px;
                height:auto;
                border-radius:5px;
            }
            button {
                padding:10px 15px;
                border:1px solid black;
                border-radius:3px;
                background:lightgreen;
            }
            a {
                text-decoration:none;
                color:black;
            }
        </style>
    </head>
    <body>
        <?php include('admin_header.php'); ?>
        <h1 style="color: rgba(37, 13, 156, 1);text-align:center;">MANAGE FLOWERS</h1>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="Flower_id" value="<?php echo $edit_data?$edit_data['Flower_id']:'';?>">
            <input type="text" name="name" placeholder="flower name" value="<?php echo $edit_data ? $edit_data['Flower_Name'] : ''; ?>" required>
            <input type="number" name="price" placeholder="price" value="<?php echo $edit_data?$edit_data['Price']:'';?>" required>
            <input type="text" name="Descriptions" placeholder="Descriptions" value="<?php echo $edit_data?$edit_data['Descriptions']:'';?>" required>
            <input type="file" name="image" accept="image/*" <?php echo $edit_data?'':'required'; ?>>
            <?php if($edit_data) {?>
                <button type="submit" name="update">UPDATE FLOWER</button>
                <a href="manage_flowers.php" style="margin-left:10px;">cancel</a>
            <?php } else { ?>
                <button type="submit" name="add">ADD FLOWER</button>
            <?php } ?>
        </form>
        <table>
            <tr>
                <th>ID</th>
                <th>IMAGE</th>
                <th>NAME</th>
                <th>PRICE</th>
                <th>DESCRIPTIONS</th>
                <th>ACTION</th>
            </tr>
            <?php while($row=mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?php echo $row['Flower_id']; ?></td>
                    <td><img src="uploads/<?php echo $row['Images']; ?>" alt="flower"></td> 
                    <td><?php echo $row['Flower_Name']; ?></td>
                    <td><?php echo $row['Price']; ?></td>
                    <td><?php echo $row['Descriptions']; ?></td>
                    <td>
                        <a href="manage_flowers.php?edit=<?php echo $row['Flower_id']; ?>"><button>EDIT</button></a>
                        <a href="manage_flowers.php?delete=<?php echo $row['Flower_id']; ?>" onclick="return confirm('delete this flower?')"><button>DELETE</button></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </body>
</html>