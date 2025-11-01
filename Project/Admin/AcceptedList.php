<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Accepted Students</title>

<!-- Styling the table and page -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 30px;
        color: #333;
    }

    table {
        width: 95%;
        margin: 30px auto;
        border-collapse: collapse;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        background-color: #fff;
    }

    table, th, td {
        border: 1px solid #dee2e6;
    }

    th, td {
        padding: 12px 15px;
        text-align: center;
    }

    th {
        background-color: #343a40;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #e9ecef;
    }

    img {
        border-radius: 8px;
        object-fit: cover;
    }
</style>
</head>

<body>
<h1>Accepted Students List</h1>

<table>
  <tr>
    <th>Slno</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Gender</th>
    <th>DOB</th>
    <th>District</th>
    <th>Place</th>
    <th>Photo</th>
  </tr>
  <?php
  		 $selQry="select * from tbl_user c inner join tbl_place p on c.place_id= p.place_id inner join tbl_district d on d.district_id=p.district_id where user_status=1";
	$result=$Con->query($selQry);
	$i=0;
	while($data=$result->fetch_assoc())
	{
		$i++;
	?>
    <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data["user_name"]?></td>
    <td><?php echo $data["user_email"]?></td>
    <td><?php echo $data["user_contact"]?></td>
    <td><?php echo $data["user_address"]?></td>
    <td><?php echo $data["user_gender"]?></td>
    <td><?php echo $data["user_dob"]?></td>
    <td><?php echo $data["district_name"]?></td>
    <td><?php echo $data["place_name"]?></td>
    <td><img src="../Assets/Files/UserPhotos/<?php echo $data["user_photo"]?>" width="100" height="100" /></td>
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
