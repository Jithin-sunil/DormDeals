<?php
session_start();
$uid=0;
include ("../Assets/Connection/Connection.php");
include("Head.php");
$selQry="select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on d.district_id = p.district_id where u.user_id='".$_SESSION["uid"]."'";
$result=$Con->query($selQry);
$data=$result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>My Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Robot&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #7ac2abff;
;
      margin: 0;
      padding: 20px;
    }
 .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
    h1 {
      text-align: center;
      color: #0f0e0eff;
    }

    .profile-card {
      background: #fff;
      width: 400px;
      margin: 30px auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }

    .profile-image {
      text-align: center;
      margin-bottom: 20px;
    }

    .profile-image img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #417021ff;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 10px 5px;
      border-bottom: 1px solid #d46262ff;
      color: #000000ff;
    }

    td:first-child {
      font-weight: bold;
      width: 40%;
    }

    .actions {
      text-align: center;
      margin-top: 20px;
    }

    .actions a {
      text-decoration: none;
      color: white;
      background: #309b30ff;
      padding: 8px 16px;
      border-radius: 5px;
      margin: 0 5px;
      transition: background 0.3s;
    }

    .actions a:hover {
      background: #064405ff;
    }
  </style>
</head>

<body>
  <h1>My Profile</h1>
  <div class="profile-card">
    <div class="profile-image">
      <img src="../Assets/Files/UserPhotos/<?php echo $data["user_photo"] ?>" alt="User Photo"/>
    </div>
    <table>
      <tr>
        <td>Name</td>
        <td><?php echo $data["user_name"] ?></td>
      </tr>
      <tr>
        <td>Email</td>
        <td><?php echo $data["user_email"] ?></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><?php echo $data["user_contact"] ?></td>
      </tr>
      <tr>
        <td>Address</td>
        <td><?php echo $data["user_address"] ?></td>
      </tr>
      <tr>
        <td>District</td>
        <td><?php echo $data["district_name"] ?></td>
      </tr>
      <tr>
        <td>Place</td>
        <td><?php echo $data["place_name"] ?></td>
      </tr>
    </table>
    <div class="actions">
      <a href="EditProfile.php">Edit Profile</a>
      <a href="ChangePassword.php">Change Password</a>
    </div>
  </div>
</body>
</html>

<?php include("Foot.php"); ?>
