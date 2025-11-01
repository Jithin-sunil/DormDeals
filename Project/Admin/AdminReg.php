
<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$email="";
$password="";
$name="";
$eid=0;
if(isset($_POST["btn_submit"]))
{
    $name=$_POST["txt_name"];
    $email=$_POST["txt_email"];
    $password=$_POST["txt_password"];
    $eid=$_POST["txt_eid"];
    if($eid==0)
    {
    $insQry="insert into tbl_admin (admin_name,admin_email,admin_password) values('".$name."','".$email."','".$password."')";
    if($Con->query($insQry))
    {
?>
<script>
alert ("Inserted Successfully");
</script>
<?php
    }
}
else
{
    $upQry="update tbl_admin set admin_name='".$name."',admin_email='".$email."',admin_password='".$password."' where admin_id=".$eid;
    if($Con->query($upQry))
        {
            ?>
            <script>
            alert("Updated Successfully");
            window.location="AdminReg.php";
            </script>
            <?php
        }
}
}
if(isset($_GET["aid"]))
{
    $delQry="delete from tbl_admin where admin_id=".$_GET["aid"];
    if($Con->query($delQry))
    {
    ?>
    <script>
    alert ("Deleted Successfully");
    window.location="AdminReg.php";
    </script>
    <?php
    }
}
if(isset($_GET["eid"]))
{
     $seledit="select * from tbl_admin where admin_id=".$_GET["eid"];
     $editdata=$Con->query($seledit);
     $datarow=$editdata->fetch_assoc();
     $name=$datarow["admin_name"];
     $email=$datarow["admin_email"];
     $password=$datarow["admin_password"];
     $eid=$datarow["admin_id"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f8;
          
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin: 25px 0;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
            color: #34495e;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 4px rgba(0,123,255,0.5);
        }

        .submit-btn {
            text-align: center;
            margin-top: 15px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            padding: 12px 22px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 35px auto;
            background-color: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #34495e;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f7ff;
        }

        a {
            margin: 0 5px;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background: #d68910;
        }

        td i {
            margin-right: 6px;
            color: #34495e;
        }
    </style>
</head>
<body>

    <h1><i class="fa-solid fa-user-shield"></i> Admin Registration</h1>
    <form method="post" action="">
        <div class="form-group">
            <label for="txt_name"><i class="fa-solid fa-user"></i> Name</label>
            <input  type="text" name="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" value="<?php echo $name; ?>" required>
            <input required type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>">
        </div>
        <div class="form-group">
            <label for="txt_email"><i class="fa-solid fa-envelope"></i> Email</label>
            <input type="email" name="txt_email" id="txt_email" value="<?php echo $email; ?>" required>
        </div>
        <div class="form-group">
            <label for="txt_password"><i class="fa-solid fa-lock"></i> Password</label>
            <input type="password" name="txt_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_password" value="<?php echo $password; ?>" required>
        </div>
        <div class="submit-btn">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit">
        </div>
    </form>

    <h1><i class="fa-solid fa-table"></i> Admin Details</h1>
    <table>
        <tr>
            <th><i class="fa-solid fa-hashtag"></i> Sl No</th>
            <th><i class="fa-solid fa-user"></i> Name</th>
            <th><i class="fa-solid fa-envelope"></i> Email</th>
            <th><i class="fa-solid fa-key"></i> Password</th>
            <th><i class="fa-solid fa-gear"></i> Action</th>
        </tr>
        <?php
        $selQry="select * from tbl_admin";
        $result=$Con->query($selQry);
        $i=0;
        while($data=$result->fetch_assoc())
        {
            $i++;
            ?>
            <tr>
                <td><?php echo $i?></td>
                <td><?php echo $data["admin_name"]?></td>
                <td><?php echo $data["admin_email"]?></td>
                <td><?php echo $data["admin_password"]?></td>
                <td>
                    <a href="AdminReg.php?aid=<?php echo $data["admin_id"]?>" class="btn-delete">
                        <i class="fa-solid fa-trash"></i> Delete
                    </a>
                    <a href="AdminReg.php?eid=<?php echo $data["admin_id"]?>" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>

</body>
</html>
<?php
include("Foot.php");
?>
