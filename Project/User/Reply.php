<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

// 1. Validate that complaint ID is passed
if (!isset($_GET["id"])) {
    echo "<script>alert('Invalid access'); window.location='ViewComplaint.php';</script>";
    exit();
}

$complaint_id = intval($_GET["id"]);

// 2. Fetch the complaint, verify ownership
$selQry = "
    SELECT c.*, u.user_name, p.product_name 
    FROM tbl_complaint c
    JOIN tbl_product p ON c.product_id = p.product_id
    JOIN tbl_user u ON c.user_id = u.user_id
    WHERE c.complaint_id = '$complaint_id' AND p.user_id = '".$_SESSION["uid"]."'
";

$result = $Con->query($selQry);
if (!$result || $result->num_rows == 0) {
    echo "<script>alert('Complaint not found or unauthorized'); window.location='ViewComplaint.php';</script>";
    exit();
}

$data = $result->fetch_assoc();

// 3. Handle reply form submission
if (isset($_POST["btn_reply"])) {
    $reply = mysqli_real_escape_string($Con, $_POST["txt_reply"]);
    $updateQry = "UPDATE tbl_complaint SET complaint_reply = '$reply' WHERE complaint_id = '$complaint_id'";
    if ($Con->query($updateQry)) {
        echo "<script>alert('Reply submitted successfully'); window.location='ViewComplaint.php';</script>";
    } else {
        echo "<script>alert('Failed to submit reply');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Reply to Complaint</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #eef2f3;
            padding: 40px;
        }
        .container {
            width: 60%;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #233038;
            margin-bottom: 20px;
        }
        .label {
            font-weight: bold;
            margin-top: 15px;
        }
        .content {
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #ccc;
        }
        textarea {
            width: 100%;
            height: 120px;
            resize: vertical;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #999;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #1e8f4d;
            color: #fff;
            padding: 10px 20px;
            margin-top: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        input[type="submit"]:hover {
            background-color: #166837;
        }
        .info-block {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Reply to Complaint</h2>

  

        <form method="post">
            <div class="label">Your Reply:</div>
            <textarea name="txt_reply" required></textarea>
            <input type="submit" name="btn_reply" value="Submit Reply">
        </form>
    
</div>

</body>
</html>

<?php include("Foot.php"); ?>
