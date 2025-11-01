
<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>College List</title>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Styling -->
<style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 30px;
        color: #222222ff;
    }

    table {
      
        margin: 0;
        border-collapse: collapse;
        box-shadow: 0 3px 10px rgba(24, 24, 24, 0.1);
        background-color: #fff;
        overflow: hidden;
    }

    th, td {
        padding: 12px 15px;
        text-align: center;
        border: 1px solid #999b9bff;
    }

    th {
        background-color: #1a1a1aff;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    img {
        border-radius: 6px;
        object-fit: cover;
    }

    /* Make Action column wider */
    th:last-child,
    td:last-child {
        min-width: 100px; /* increased width */
    }

    .action-links a {
        text-decoration: none;
        margin: 4px 0;
        display: inline-block;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 14px;
        transition: 0.3s;
        width: 90px;
    }

    .action-links a.delete {
        color: #fff;
        background: #e74c3c;
    }

    .action-links a.delete:hover {
        background: #66170eff;
    }

    .action-links a.edit {
        color: #fff;
        background: #155b83ff;
    }

    .action-links a.edit:hover {
        background: #08236fff;
    }
</style>
</head>

<body>
<h1><i class="fa-solid fa-building-columns"></i> College List</h1>

<table>
  <tr>
    <th><i class="fa-solid fa-hashtag"></i> Slno</th>
    <th><i class="fa-solid fa-user-graduate"></i> Name</th>
    <th><i class="fa-solid fa-envelope"></i> Email</th>
    <th><i class="fa-solid fa-location-dot"></i> Address</th>
    <th><i class="fa-solid fa-id-card"></i> Proof</th>
    <th><i class="fa-solid fa-image"></i> Photo</th>
    <th><i class="fa-solid fa-align-left"></i> Bio</th>
    <th><i class="fa-solid fa-city"></i> District</th>
    <th><i class="fa-solid fa-map-pin"></i> Place</th>
    <th><i class="fa-solid fa-landmark"></i> Logo</th>
    <th><i class="fa-solid fa-gears"></i> Action</th>
  </tr>
  <?php
     $selQry="select * from tbl_college c 
              inner join tbl_place p on c.place_id= p.place_id 
              inner join tbl_district d on d.district_id=p.district_id ";
    $result=$Con->query($selQry);
    $i=0;
    while($data=$result->fetch_assoc())
    {
        $i++;
  ?>
    <tr>
        <td><?php echo $i?></td>
        <td><?php echo $data["college_name"]?></td>
        <td><?php echo $data["college_email"]?></td>
        <td><?php echo $data["college_address"]?></td>
        <td><img src="../Assets/Files/UserPhotos/<?php echo $data["college_proof"]?>" width="90" height="90" /></td>
        <td><img src="../Assets/Files/UserPhotos/<?php echo $data["college_photo"]?>" width="90" height="90" /></td>
        <td><?php echo $data["college_bio"]?></td>
        <td><?php echo $data["district_name"]?></td>
        <td><?php echo $data["place_name"]?></td>
        <td><img src="../Assets/Files/UserPhotos/<?php echo $data["college_logo"]?>" width="90" height="90" /></td>
        <td class="action-links">
            <a class="delete" href="College.php?did=<?php echo $data["college_id"]?>">
                <i class="fa-solid fa-trash"></i> Delete
            </a><br>
            <a class="edit" href="College.php?eid=<?php echo $data["college_id"]?>">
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
