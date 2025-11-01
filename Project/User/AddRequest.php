<?php
include ("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$wish = "";
$wishdescription="";


if (isset($_POST["btn_submit"])) 
    {
    $wish = $_POST["txt_wishtitle"];
     $wishdescription = $_POST["txt_wishdescription"];
        $insQry = "INSERT INTO tbl_wish(wish_title,wish_details,wish_date,user_id) VALUES ('" . $wish . "','" .$wishdescription. "',now(),'".$_SESSION["uid"]."')";
        if ($Con->query($insQry))
        {
            echo "<script>alert('Inserted Successfully');</script>";
        }
    } 
if (isset($_GET["cid"])) {
    $delQry = "DELETE FROM tbl_category WHERE wish_id=" . $_GET["cid"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='wish.php';
        </script>";
    }
}

        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishes</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f9fafb;
            font-family: 'Inter', sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16,185,129,0.25);
        }
        .btn-submit {
            background-color: #10b981;
            color: white;
            font-weight: 500;
        }
        .btn-submit:hover {
            background-color: #059669;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2><i class="fa-solid fa-heart text-danger"></i> Create a Wish</h2>
    <form name="form1" method="post" action="">
        <!-- Wish Title -->
        <div class="mb-3">
            <label for="txt_wishtitle" class="form-label">
                <i class="fa-solid fa-pen"></i> Wish Title
            </label>
            <input type="text" name="txt_wishtitle" id="txt_wishtitle" class="form-control" placeholder="Enter your wish title">
        </div>

        <!-- Wish Description -->
        <div class="mb-3">
            <label for="txt_wishdescription" class="form-label">
                <i class="fa-solid fa-align-left"></i> Wish Description
            </label>
            <textarea name="txt_wishdescription" id="txt_wishdescription" class="form-control" rows="4" placeholder="Describe your wish..."></textarea>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-submit">
                <i class="fa-solid fa-paper-plane"></i> Submit Wish
            </button>
        </div>
    </form>
</div>

</body>
</html>
<?php
include("Foot.php");
?>
