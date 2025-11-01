<?php 
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Solved Complaints</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Font Awesome Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
  body {
    font-family: 'Inter', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 20px;
  }
  h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
  }
  table {
    width: 90%;
    margin: auto;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  }
  table th, table td {
    padding: 12px 15px;
    text-align: left;
  }
  table th {
    background: #34495e;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
  }
  table tr:nth-child(even) {
    background: #f9f9f9;
  }
  table tr:hover {
    background: #f1f7ff;
    transition: 0.3s;
  }
  td i {
    margin-right: 6px;
    color: #34495e;
  }
</style>
</head>
<body>
<h1><i class="fa-solid fa-circle-check"></i> Solved Complaints</h1>

<table>
  <tr>
    <th><i class="fa-solid fa-hashtag"></i> Sl. No</th>
    <th><i class="fa-solid fa-book"></i> Subject</th>
    <th><i class="fa-solid fa-file-alt"></i> Complaint</th>
    <th><i class="fa-solid fa-reply"></i> Reply</th>
    <th><i class="fa-solid fa-user"></i> User Name</th>
    <th><i class="fa-solid fa-phone"></i> Contact</th>
    <th><i class="fa-solid fa-envelope"></i> Email</th>
  </tr>
   <?php
     $selQry="select * from tbl_complaint c inner join tbl_user u on c.user_id = u.user_id where c.complaint_status='1'";
     $result=$Con->query($selQry);
     $i=0;
     while($data=$result->fetch_assoc())
     { 
       $i++;
   ?>
  <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data["complaint_subject"] ?></td>
    <td><?php echo $data["complaint_content"]?></td>
    <td><?php echo $data["complaint_reply"]?></td>
    <td><i class="fa-solid fa-user"></i><?php echo $data["user_name"]?></td>
    <td><i class="fa-solid fa-phone"></i><?php echo $data["user_contact"]?></td>
    <td><i class="fa-solid fa-envelope"></i><?php echo $data["user_email"]?></td>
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
