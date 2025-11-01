<?php
include ("../Assets/Connection/Connection.php");

if(isset($_POST["btn_SignUp"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_email"];
	$contact=$_POST["txt_contact"];
	$address=$_POST["txt_address"];
	$gender=$_POST["btn_gender"];
	$dob=$_POST["txt_dob"];
	$district=$_POST["sel_district"];
	$place=$_POST["sel_place"];
	$photo=$_FILES["file_photo"]["name"];
	$tempphoto=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($tempphoto,"../Assets/Files/UserPhotos/".$photo);
	$proof=$_FILES["file_proof"]["name"];
	$tempproof=$_FILES["file_proof"]["tmp_name"];
	move_uploaded_file($tempproof,"../Assets/Files/UserPhotos/".$photo);
	$password=$_POST["txt_password"];
	$repassword=$_POST["txt_repassword"];
	if($password==$repassword)
	{
		$insQry="insert into tbl_user(user_name,user_email,user_contact,user_address,user_gender,user_dob,user_photo,user_proof,user_password,place_id)values('".$name."','".$email."','".$contact."','".$address."','".$gender."','".$dob."','".$photo."','".$proof."','".$password."','".$place."')";
		if($Con->query($insQry))
		{
			?>
			<script>
				alert ("Inserted Successfully");
			</script>
			<?php
		}
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <script src="../Assets/JQ/jQuery.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f8;
      padding: 50px;
    }

    h1 {
      text-align: center;
      color: #333;
    }

    form {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
    }

    td {
      padding: 10px;
      vertical-align: top;
    }

    input[type="text"],
    input[type="email"],
    input[type="date"],
    input[type="password"],
    select,
    input[type="file"] {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    input[type="radio"] {
      margin-right: 5px;
    }

    input[type="submit"] {
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-right: 10px;
    }

    input[type="submit"]:hover {
      background-color: #0056b3;
    }

    a {
      text-decoration: none;
      color: #007bff;
    }

    a:hover {
      text-decoration: underline;
    }

    .links {
      text-align: center;
      padding-top: 15px;
    }
  </style>
</head>

<body>
  <h1>User Registration</h1>
  <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
    <table>
      <tr>
        <td>Name</td>
        <td><input required type="text" name="txt_name" id="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" /></td>
      </tr>
      <tr>
        <td>E-mail</td>
        <td><input required type="email" name="txt_email" id="txt_email" /></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><input required type="text" name="txt_contact" id="txt_contact" pattern="[7-9]{1}[0-9]{9}" title="Phone number with 7-9 and remaining 9 digit with 0-9" /></td>
      </tr>
      <tr>
        <td>Address</td>
        <td><input required type="text" name="txt_address" id="txt_address" /></td>
      </tr>
      <tr>
        <td>Gender</td>
        <td>
          <input required type="radio" name="btn_gender" value="male" /> Male
          <input required type="radio" name="btn_gender" value="female" /> Female
        </td>
      </tr>
      <tr>
        <td>DOB</td>
        <td><input required type="date" name="txt_dob" id="txt_dob" /></td>
      </tr>
      <tr>
        <td>District</td>
        <td>
          <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
            <option value="">--select--</option>
            <?php
            $selQry="select *from tbl_district ";
            $result=($Con->query($selQry));
            while($dataopt=$result->fetch_assoc())
            {
              ?>
              <option value="<?php echo $dataopt["district_id"]?>">
                <?php echo $dataopt["district_name"]?>
              </option>
              <?php
            }
            ?>
          </select>
        </td>
      </tr>
      <tr>
        <td>Place</td>
        <td>
          <select name="sel_place" id="sel_place" required>
            <option value="">--select--</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>Photo</td>
        <td><input required type="file" name="file_photo" id="file_photo" /></td>
      </tr>
      <tr>
        <td>Proof</td>
        <td><input required type="file" name="file_proof" id="file_proof" title="Must contain college id-proof" /></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><input required type="password" name="txt_password" id="txt_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" /></td>
      </tr>
      <tr>
        <td>Re-Enter Password</td>
        <td><input required type="password" name="txt_repassword" id="txt_repassword" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" /></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_SignUp" id="btn_SignUp" value="SignUp" />
          <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" />
        </td>
      </tr>
    </table>
    <div class="links">
      <a href="Login.php">Login</a> |
      <a href="Index.php">Home</a>
    </div>
  </form>

  <script>
    function getPlace(did) {
      $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function (result) {
          $("#sel_place").html(result);
        }
      });
    }
    

     function setDOBLimit() {
    let today = new Date();
    let year = today.getFullYear() - 18; // subtract 18 years
    let month = String(today.getMonth() + 1).padStart(2, '0');
    let day = String(today.getDate()).padStart(2, '0');
    let maxDate = `${year}-${month}-${day}`;
    
    // set max attribute in calendar
    document.getElementById("txt_dob").max = maxDate;
  }

  window.onload = setDOBLimit;
  </script>
</body>
</html>
