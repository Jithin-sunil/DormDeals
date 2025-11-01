<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';

function sendMail($toEmail, $subject, $bodyContent) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dormdeals1992@gmail.com'; 
        $mail->Password = 'lqjo lpwm hvne szjs';     
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('dormdeals1992@gmail.com', 'Dorm Deals');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyContent;

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}


if(isset($_GET["wid"])) {
    $upQry1="UPDATE tbl_booking SET booking_status=3 WHERE booking_id='".$_GET["wid"]."' AND booking_status=2";
    if($Con->query($upQry1)) {
        $res = $Con->query("SELECT * 
                            FROM tbl_booking b 
                            INNER JOIN tbl_user u ON b.user_id=u.user_id 
                            WHERE b.booking_id='".$_GET["wid"]."'");
        $row = $res->fetch_assoc();

        $subject = "Your Order has been Packed!";
        $body = "<h3>Hello ".$row['user_name'].",</h3>
                 <p>Your order has been <b>Packed</b> and is getting ready for shipping.</p>
                 <p>Thank you for shopping with Dorm Deals!</p>";

        sendMail($row['user_email'], $subject, $body);
        ?>
        <script>
            alert("The product has been Packed & Email Sent");
            window.location="ViewBooking.php";
        </script>
        <?php
    }
}

if(isset($_GET["xid"])) {
    $upQry2="UPDATE tbl_booking SET booking_status=4 WHERE booking_id='".$_GET["xid"]."' AND booking_status=3";
    if($Con->query($upQry2)) {
        $res = $Con->query("SELECT * 
                            FROM tbl_booking b 
                            INNER JOIN tbl_user u ON b.user_id=u.user_id 
                            WHERE b.booking_id='".$_GET["xid"]."'");
        $row = $res->fetch_assoc();

        $subject = "Your Order has been Shipped!";
        $body = "<h3>Hello ".$row['user_name'].",</h3>
                 <p>Your order has been <b>Shipped</b> and is on its way.</p>";

        sendMail($row['user_email'], $subject, $body);
        ?>
        <script>
            alert("The product has been Shipped & Email Sent");
            window.location="ViewBooking.php";
        </script>
        <?php
    }
}


if(isset($_GET["yid"])) {
    $upQry3="UPDATE tbl_booking SET booking_status=5 WHERE booking_id='".$_GET["yid"]."' AND booking_status=4";
    if($Con->query($upQry3)) {
        $res = $Con->query("SELECT * 
                            FROM tbl_booking b 
                            INNER JOIN tbl_user u ON b.user_id=u.user_id 
                            WHERE b.booking_id='".$_GET["yid"]."'");
        $row = $res->fetch_assoc();

        $subject = "Your Order is Out for Delivery!";
        $body = "<h3>Hello ".$row['user_name'].",</h3>
                 <p>Your order is <b>Out for Delivery</b>. Please keep your phone handy.</p>";

        sendMail($row['user_email'], $subject, $body);
        ?>
        <script>
            alert("The product is Out for Delivery & Email Sent");
            window.location="ViewBooking.php";
        </script>
        <?php
    }
}

if(isset($_GET["zid"])) {
    $upQry4="UPDATE tbl_booking SET booking_status=6 WHERE booking_id='".$_GET["zid"]."' AND booking_status=5";
    if($Con->query($upQry4)) {
        $res = $Con->query("SELECT * 
                            FROM tbl_booking b 
                            INNER JOIN tbl_user u ON b.user_id=u.user_id 
                            WHERE b.booking_id='".$_GET["zid"]."'");
        $row = $res->fetch_assoc();

        $subject = "Your Order has been Delivered!";
        $body = "<h3>Hello ".$row['user_name'].",</h3>
                 <p>Great news! Your order has been <b>Delivered</b>.</p>
                 <p>We hope you enjoy your purchase. Thank you for choosing Dorm Deals!</p>";

        sendMail($row['user_email'], $subject, $body);
        ?>
        <script>
            alert("The product is Delivered & Email Sent");
            window.location="ViewBooking.php";
        </script>
        <?php
    }
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Booking</title>
<h1>Your Booking</h1>
<style>
  body {
      background-color: #7ac2abff;
    font-family: 'Segoe UI', sans-serif;
    margin: 20px;
  } .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
  table {
    width: 100%;
    background: #fff;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  th, td {
    border: 1px solid #ccc;
    padding: 12px;
    text-align: center;
  }
  th {
    background-color: #007b8a;
    color: white;
  }
   h1 {

    color: black;
  }
  tr:nth-child(even) {
    background-color: #f9f9f9;
  }
  img {
    border-radius: 4px;
  }
  a {
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 4px;
 
    color: white;
    font-size: 13px;
    margin: 2px;
    display: inline-block;
  }
 
  
  .icon {
    margin-right: 6px;
  }
</style>

</head>
<body>

<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <th><i class="fas fa-list-ol icon"></i>Sl.No</th>
      <th><i class="fas fa-image icon"></i>Image</th>
      <th><i class="fas fa-box icon"></i>Name</th>
      <th><i class="fas fa-info-circle icon"></i>Details</th>
      <th><i class="fas fa-tags icon"></i>Category</th>
      <th><i class="fas fa-tag icon"></i>Subcategory</th>
      <th><i class="fas fa-rupee-sign icon"></i>Price</th>
      <th><i class="fas fa-calendar-alt icon"></i>Booking Date</th>
      <th><i class="fas fa-cogs icon"></i>Action</th>
    </tr>

    <?php

$selQry = "SELECT c.*, b.*, p.*, s.*, ca.*, b.user_id AS buyer_id 
           FROM tbl_cart c 
           INNER JOIN tbl_booking b ON c.booking_id = b.booking_id 
           INNER JOIN tbl_product p ON p.product_id = c.product_id 
           INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id 
           INNER JOIN tbl_category ca ON ca.category_id = s.category_id 
           WHERE p.user_id = '" . $_SESSION['uid'] . "'";


       $result=$Con->query($selQry);
    $i=0;
    while($data=$result->fetch_assoc())
    {
      $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><img height="50" width="40" src="../Assets/Files/ProductPhotos/<?php echo $data["product_photo"] ?>"/> </td>
      <td><?php echo $data["product_title"] ?></td>
      <td><?php echo $data["product_description"] ?></td>
      <td><?php echo $data["category_name"] ?></td>
      <td><?php echo $data["subcategory_name"] ?></td>
      <td>₹<?php echo $data["product_price"] ?></td>
      <td><?php echo $data["booking_date"] ?></td>
      <td>
        <?php 
        if($data['cart_status']==0 && $data['booking_status']==7)
{
  echo "<i class='fas fa-ban icon'></i> Cancelled";
}
else if($data['booking_status']==1)
{
  echo "<i class='fas fa-clock icon'></i> Payment Pending";
}
else if($data['booking_status']==2)
{
  echo "<i class='fas fa-check-circle icon'></i> Payment Completed<br/>";
  ?>
  <a href="ViewBooking.php?wid=<?php echo $data["booking_id"]?>">
    <i class="fas fa-box icon"></i>Packed
  </a>
 <a href="ChatU.php?rid=<?php echo $data["buyer_id"] ?>">
    <i class="fas fa-comments icon"></i>Chat
</a>

  <?php
}
else if($data['booking_status']==3)
{
  echo "<i class='fas fa-box icon'></i> Product Packed<br/>";
  ?>
 <a href="ChatU.php?rid=<?php echo $data["buyer_id"] ?>">
    <i class="fas fa-comments icon"></i>Chat
</a>

  <a href="ViewBooking.php?xid=<?php echo $data["booking_id"]?>">
    <i class="fas fa-shipping-fast icon"></i>Shipped
  </a>
  <?php
}
else if($data['booking_status']==4)
{
  echo "<i class='fas fa-truck-moving icon'></i> Product is Shipped<br/>";
  ?>
  <a href="ChatU.php?rid=<?php echo $data["buyer_id"] ?>">
    <i class="fas fa-comments icon"></i>Chat
</a>

  <a href="ViewBooking.php?yid=<?php echo $data["booking_id"]?>">
    <i class="fas fa-route icon"></i>Out for Delivery
  </a>
  <?php
}
else if($data['booking_status']==5)
{
  echo "<i class='fas fa-route icon'></i> Out for Delivery<br/>";
  ?>
  <a href="ChatU.php?rid=<?php echo $data["buyer_id"] ?>">
    <i class="fas fa-comments icon"></i>Chat
</a>

  <a href="ViewBooking.php?zid=<?php echo $data["booking_id"]?>">
    <i class="fas fa-check icon"></i>Delivered
  </a>
  <?php
}
else if($data['booking_status']==6)
{
  echo "<i class='fas fa-check-double icon'></i> Product Delivered";
}

        ?>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>

<?php include("Foot.php"); ?>
</body>
</html>
