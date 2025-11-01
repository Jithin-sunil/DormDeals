<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

if (isset($_GET["cid"])) {
    $_SESSION["compid"] = $_GET["cid"];
    header("location:ReplyNow.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>User Complaints</title>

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
  h1, h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
  }
  table {
    width: 95%;
    margin: auto;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 50px;
  }
  table th, table td {
    padding: 12px 15px;
    text-align: center;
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
  .btn-reply {
    display: inline-block;
    background: #28a745;
    color: #fff;
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s;
  }
  .btn-reply i {
    margin-right: 5px;
    color: #fff;
  }
  .btn-reply:hover {
    background: #218838;
  }
  .overdue {
    color: red;
    font-weight: bold;
  }
</style>
</head>
<body>

<h1><i class="fa-solid fa-triangle-exclamation"></i> User Complaints</h1>

<!-- ✅ Normal Unreplied Complaints Table -->
<table>
  <tr>
    <th>Sl. No</th>
    <th>Subject</th>
    <th>Complaint</th>
    <th>User Name</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Action</th>
  </tr>
   <?php
     $selQry = "SELECT * FROM tbl_complaint c 
                INNER JOIN tbl_user u ON c.user_id = u.user_id 
                WHERE c.complaint_reply IS NULL OR c.complaint_reply = ''";
     $result = $Con->query($selQry);
     $i = 0;
     while ($data = $result->fetch_assoc()) {
       $i++;
   ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data["complaint_subject"] ?></td>
    <td><?php echo $data["complaint_content"] ?></td>
    <td><?php echo $data["user_name"] ?></td>
    <td><?php echo $data["user_contact"] ?></td>
    <td><?php echo $data["user_email"] ?></td>
    <td>
      <a href="ReplyNow.php?cid=<?php echo $data['complaint_id'] ?>" class="btn-reply">
        <i class="fa-solid fa-reply"></i> Reply
      </a>
    </td>
  </tr>
  <?php
     }
   ?>
</table>

<!-- ✅ Overdue Complaints Section -->
<h2><i class="fa-solid fa-clock"></i> Overdue Complaints (More than 7 Days)</h2>

<table>
  <tr>
    <th>Sl. No</th>
    <th>Subject</th>
    <th>Complaint</th>
    <th>User Name</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Complaint Date</th>
    <th>Days Pending</th>
    <th>Action</th>
  </tr>
   <?php
     $selOverdue = "SELECT *, DATEDIFF(CURDATE(), c.complaint_date) AS days_pending 
                    FROM tbl_complaint c 
                    INNER JOIN tbl_user u ON c.user_id = u.user_id 
                    WHERE 
                        c.product_id != 0 
                        AND (c.complaint_reply IS NULL OR c.complaint_reply = '') 
                        AND DATEDIFF(CURDATE(), c.complaint_date) > 7";
     $resOverdue = $Con->query($selOverdue);
     $j = 0;
     while ($row = $resOverdue->fetch_assoc()) {
       $j++;
   ?>
  <tr>
    <td><?php echo $j ?></td>
    <td><?php echo $row["complaint_subject"] ?></td>
    <td><?php echo $row["complaint_content"] ?></td>
    <td><?php echo $row["user_name"] ?></td>
    <td><?php echo $row["user_contact"] ?></td>
    <td><?php echo $row["user_email"] ?></td>
    <td><?php echo $row["complaint_date"] ?></td>
    <td class="overdue"><?php echo $row["days_pending"] ?> days</td>
    <td>
      <a href="ReplyNow.php?cid=<?php echo $row['complaint_id'] ?>" class="btn-reply">
        <i class="fa-solid fa-reply"></i> Reply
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
