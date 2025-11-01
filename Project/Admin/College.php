<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");

$eid = 0;
$name = $email = $address = $pincode = $proof = $photo = $district = $bio = $place = $logo = "";
$cid = 0;

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $address = $_POST["txt_address"];
    $pincode = $_POST["txt_pincode"];

    $proof = $_FILES["file_proof"]["name"];
    $tempproof = $_FILES["file_proof"]["tmp_name"];
    move_uploaded_file($tempproof, "../Assets/Files/UserPhotos/" . $proof);

    $photo = $_FILES["file_photo"]["name"];
    $tempphoto = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($tempphoto, "../Assets/Files/UserPhotos/" . $photo);

    $bio = $_POST["txt_bio"];
    $district = $_POST["sel_district"];
    $place = $_POST["sel_place"];

    $logo = $_FILES["file_logo"]["name"];
    $templogo = $_FILES["file_logo"]["tmp_name"];
    move_uploaded_file($templogo, "../Assets/Files/UserPhotos/" . $logo);

    $eid = $_POST["txt_eid"];

    if ($eid == 0) {
        $insQry = "INSERT INTO tbl_college (college_name, college_email, college_address, college_pincode, college_proof, college_photo, college_bio, place_id, college_logo) 
                   VALUES ('$name', '$email', '$address', '$pincode', '$proof', '$photo', '$bio', '$place', '$logo')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Inserted Successfully'); window.location='College.php';</script>";
        }
    } else {
        $UpQry = "UPDATE tbl_college SET college_name='$name', college_email='$email', college_address='$address', college_pincode='$pincode', college_proof='$proof', college_photo='$photo', college_bio='$bio', place_id='$place', college_logo='$logo' WHERE college_id=$eid";
        if ($Con->query($UpQry)) {
            echo "<script>alert('Updated Successfully'); window.location='College.php';</script>";
        }
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_college WHERE college_id=" . $_GET["did"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='College.php';</script>";
    }
}

if (isset($_GET["eid"])) {
    $seledit = "SELECT * FROM tbl_college WHERE college_id=" . $_GET["eid"];
    $editdata = $Con->query($seledit);
    $datarow = $editdata->fetch_assoc();

    $name = $datarow["college_name"];
    $email = $datarow["college_email"];
    $address = $datarow["college_address"];
    $pincode = $datarow["college_pincode"];
    $proof = $datarow["college_proof"];
    $photo = $datarow["college_photo"];
    $bio = $datarow["college_bio"];
    $district = $datarow["district_id"];
    $place = $datarow["place_id"];
    $logo = $datarow["college_logo"];
    $eid = $datarow["college_id"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>College Registration</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background: #f0f4f8;
     
    }
    .containers {
      max-width: 750px;
      margin: 40px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #0a0a0a;
      margin-bottom: 25px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
      margin-bottom: 18px;
    }
    label {
      margin-bottom: 6px;
      font-weight: bold;
      color: #333;
    }
    label i {
      margin-right: 6px;
      color: #007bff;
    }
    input[type="text"],
    select,
    input[type="file"] {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }
    input[type="text"]:focus,
    select:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 5px rgba(0,123,255,0.5);
    }
    input[type="submit"] {
      background: #007bff;
      color: white;
      padding: 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-size: 17px;
      font-weight: bold;
      transition: 0.3s;
    }
    input[type="submit"]:hover {
      background: #0056b3;
    }
    @media (max-width: 600px) {
      .container {
        margin: 20px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="containers">
  <h1><i class="fa-solid fa-building-columns"></i> College Registration</h1>
  <form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="txt_eid" value="<?php echo $eid; ?>">

    <div class="form-group">
      <label for="txt_name"><i class="fa-solid fa-school"></i> College Name</label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $name; ?>" required>
    </div>

    <div class="form-group">
      <label for="txt_email"><i class="fa-solid fa-envelope"></i> Email</label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $email; ?>" required>
    </div>

    <div class="form-group">
      <label for="txt_address"><i class="fa-solid fa-location-dot"></i> Address</label>
      <input type="text" name="txt_address" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_address" value="<?php echo $address; ?>" required>
    </div>

    <div class="form-group">
      <label for="txt_pincode"><i class="fa-solid fa-map-pin"></i> Pincode</label>
      <input type="text" name="txt_pincode" pattern="^[1-9][0-9]{2}\s{0,1}[0-9]{3}$" 
  maxlength="7" 
  title="Please enter a valid 6-digit Indian" id="txt_pincode" value="<?php echo $pincode; ?>" required>
    </div>


    <div class="form-group">
      <label for="file_proof"><i class="fa-solid fa-id-card"></i> Proof</label>
      <input required type="file" name="file_proof" id="file_proof">
    </div>
    <div class="form-group">
      <label for="file_photo"><i class="fa-solid fa-image"></i> Photo</label>
      <input required type="file" name="file_photo" id="file_photo">
    </div>

    <div class="form-group">
      <label for="txt_bio"><i class="fa-solid fa-align-left"></i> Bio</label>
      <input required type="text" name="txt_bio" id="txt_bio" value="<?php echo $bio; ?>">
    </div>

    <div class="form-group">
      <label for="sel_district"><i class="fa-solid fa-city"></i> District</label>
      <select name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
        <option value="">--Select--</option>
        <?php
        $selQry = "SELECT * FROM tbl_district";
        $result = $Con->query($selQry);
        while ($dataopt = $result->fetch_assoc()) {
          $selected = ($dataopt["district_id"] == $district) ? "selected" : "";
          echo "<option value='{$dataopt["district_id"]}' $selected>{$dataopt["district_name"]}</option>";
        }
        ?>
      </select>
    </div>

    <div class="form-group">
      <label for="sel_place"><i class="fa-solid fa-map-location-dot"></i> Place</label>
      <select name="sel_place" id="sel_place" required>
        <option value="">--Select--</option>
      </select>
    </div>

    <div class="form-group">
      <label for="file_logo"><i class="fa-solid fa-landmark"></i> Logo</label>
      <input required type="file" name="file_logo" id="file_logo">
    </div>

    <input type="submit" name="btn_submit" value="Submit">
  </form>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {
        $("#sel_place").html(result);
      }
    });
  }

  // Optional: Trigger getPlace on page load if editing
  <?php if ($district) { ?>
    getPlace('<?php echo $district; ?>');
    setTimeout(function () {
      $("#sel_place").val('<?php echo $place; ?>');
    }, 500);
  <?php } ?>
</script>

</body>
</html>

<?php include("Foot.php"); ?>
