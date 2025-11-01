<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

$selQry = "select * from tbl_user where user_id='" . $_SESSION['uid'] . "'";
$res = $Con->query($selQry);
$data = $res->fetch_assoc();

if (isset($_POST["btn_update"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];
    
    $upQry = "update tbl_user set user_name='" . $name . "', user_email='" . $email . "', user_contact='" . $contact . "', user_address='" . $address . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Updated Successfully");
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Edit Profile</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Open Sans', sans-serif;
         background-color: #7ac2abff;
      margin: 0;
      padding: 40px 20px;
    }

    h1 {
      font-family: 'Poppins', sans-serif;
      text-align: center;
      color: #0c0d0dff;
      font-size: 32px;
      margin-bottom: 30px;
    }
  .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
    .form-container {
      background-color: #ffffff;
      max-width: 450px;
      margin: 0 auto;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.08);
    }

    table {
      width: 100%;
    }

    td {
      padding: 10px 0;
      vertical-align: middle;
      font-weight: 600;
      font-size: 14px;
      color: #1c1c1dff;
    }

    input[type="text"], input[type="email"] {
      width: 100%;
      padding: 10px;
      font-size: 14px;
      border: 1px solid #0a0a0aff;
      border-radius: 5px;
      font-family: 'Open Sans', sans-serif;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus, input[type="email"]:focus {
      border-color: #08430aff;
      outline: none;
    }

    input[type="submit"] {
      background-color: #20b228ff;
      color: white;
      padding: 10px 20px;
      border: none;
      font-weight: bold;
      font-size: 15px;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 15px;
      font-family: 'Poppins', sans-serif;
      transition: background 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #388E3C;
    }

    .btn-row {
      text-align: center;
    }
  </style>
</head>

<body>
  <h1>Edit Profile</h1>
  <div class="form-container">
    <form id="form1" name="form1" method="post" action="">
      <table>
        <tr>
          <td>Name</td>
          <td>
            <input required type="text" name="txt_name" id="txt_name"
              title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
              pattern="^[A-Z]+[a-zA-Z ]*$"
              value="<?php echo $data['user_name']; ?>" />
          </td>
        </tr>
        <tr>
          <td>Email</td>
          <td>
            <input type="email" required name="txt_email" id="txt_email"
              value="<?php echo $data['user_email']; ?>" />
          </td>
        </tr>
        <tr>
          <td>Contact</td>
          <td>
            <input type="text" required name="txt_contact" id="txt_contact"
              pattern="[7-9]{1}[0-9]{9}"
              title="Phone number should start with 7-9 and be 10 digits"
              value="<?php echo $data['user_contact']; ?>" />
          </td>
        </tr>
        <tr>
          <td>Address</td>
          <td>
            <input type="text" required name="txt_address" id="txt_address"
              value="<?php echo $data['user_address']; ?>" />
          </td>
        </tr>
        <tr>
          <td colspan="2" class="btn-row">
            <input type="submit" name="btn_update" id="btn_update" value="Update" />
          </td>
        </tr>
      </table>
    </form>
  </div>
</body>
</html>


<?php include("Foot.php"); ?>