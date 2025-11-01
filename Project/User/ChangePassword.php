<?php
session_start();
include ("../Assets/Connection/Connection.php");
include("Head.php");

if(isset($_POST["btn_Changepassword"]))
{
	$password = $_POST["txt_newpassword"];
	$repassword = $_POST["txt_retypepass"];
	if($password == $repassword)
	{
		$upQry = "update tbl_user set user_password='".$password."' where user_id='".$_SESSION["uid"]."'";
		if($Con->query($upQry))
		{
			?>
			<script>alert("Updated Successfully");</script>
			<?php
		}
	}
	else
	{
		?>
		<script>alert("Password doesn't Match");</script>
		<?php
	}
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Change Password</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&family=Open+Sans&display=swap" rel="stylesheet">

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
      color: #060606ff;
      font-size: 28px;
      margin-bottom: 30px;
    }
     
        .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
    

    form {
      background-color: #ffffff;
      max-width: 420px;
      margin: 0 auto;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0px 8px 25px rgba(5, 5, 5, 0.08);
    }

    table {
      width: 100%;
      border: none;
    }

    td {
      padding: 10px 0;
      font-size: 14px;
      font-weight: 600;
      color: #070707ff;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      font-size: 14px;
      border: 1px solid #100f0fff;
      border-radius: 5px;
      transition: border-color 0.3s;
      font-family: 'Open Sans', sans-serif;
    }

    input[type="text"]:focus, input[type="password"]:focus {
      border-color: #439646ff;
      outline: none;
    }

    input[type="submit"] {
      background-color: #329c35ff;
      color: white;
      padding: 10px 16px;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      font-weight: 600;
      margin: 10px 5px 0 5px;
      cursor: pointer;
      font-family: 'Poppins', sans-serif;
      transition: background 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0b510eff;
    }

    .button-group {
      text-align: center;
      padding-top: 10px;
    }
  </style>
</head>

<body>
  <h1>Change Password</h1>
  <form id="form1" name="form1" method="post" action="">
    <table>
      <tr>
        <td>Old Password</td>
        <td>
          <input type="text" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                 title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" 
                 required name="txt_oldpassword" id="txt_oldpassword" />
        </td>
      </tr>
      <tr>
        <td>New Password</td>
        <td>
          <input type="text" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                 title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" 
                 required name="txt_newpassword" id="txt_newpassword" />
        </td>
      </tr>
      <tr>
        <td>Re-Type Password</td>
        <td>
          <input type="text" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                 title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" 
                 required name="txt_retypepass" id="txt_retypepass" />
        </td>
      </tr>
      <tr>
        <td colspan="2" class="button-group">
          <input type="submit" name="btn_Changepassword" id="btn_Changepassword" value="Change Password" />
          <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" />
        </td>
      </tr>
    </table>
  </form>
</body>
</html>

<?php include("Foot.php"); ?>
