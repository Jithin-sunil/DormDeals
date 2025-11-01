<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

if (isset($_POST["btn_submit"])) {
    $subject = $_POST["txt_subject"];
    $complaint = $_POST["txt_complaint"];
    
    $product_id = isset($_GET["pid"]) ? intval($_GET["pid"]) : 0;

    $insQry = "INSERT INTO tbl_complaint (complaint_subject, complaint_content, user_id, product_id,complaint_date)
               VALUES ('$subject', '$complaint', '".$_SESSION["uid"]."', '$product_id',curdate())";

    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "PostComplaint.php";
        </script>
        <?php
    }
}


if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = " . $_GET["did"];
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "PostComplaint.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Post Complaint</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Poppins:wght@500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
                   background-color: #7ac2abff;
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
            font-family: 'Poppins', sans-serif;
            color: #0f0f10ff;
            margin-top: 40px;
        }

        form {
            width: 60%;
            margin: 0 auto;
            background-color: #f8f3f3ff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 50px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td {
            padding: 12px;
            font-size: 14px;
            color: #070707ff;
        }

        td:first-child {
            font-weight: bold;
            width: 25%;
            background-color: #f2f2f2;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #181818ff;
            border-radius: 6px;
            font-size: 14px;
            font-family: 'Roboto', sans-serif;
        }

        input[type="submit"] {
            background-color: #209947ff;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            margin: 0 5px;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #233038ff;
        }

        .complaints-table {
            width: 90%;
            margin: 0 auto 60px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .complaints-table th, .complaints-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #060606ff;
        }

        .complaints-table th {
            background-color: #1d8364ff;
            color: white;
            font-family: 'Poppins', sans-serif;
        }

        .complaints-table td a {
            color: #ae382aff;
            text-decoration: none;
            font-weight: bold;
        }

        .complaints-table td a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<h1>Post Complaint</h1>

<form method="post" action="">
    <table>
        <tr>
            <td>Subject</td>
            <td><input type="text" name="txt_subject" id="txt_subject" required /></td>
        </tr>
        <tr>
            <td>Complaint</td>
            <td><textarea name="txt_complaint" id="txt_complaint" cols="45" rows="5" required></textarea></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                <input type="submit" name="txt_cancel" id="txt_cancel" value="Cancel" />
            </td>
        </tr>
    </table>
</form>

<h1>Complaints</h1>

<table class="complaints-table">
    <tr>
        <th>Sl. No</th>
        <th>Subject</th>
        <th>Complaint</th>
        <th>Reply</th>
        <th>Action</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_complaint WHERE user_id='".$_SESSION["uid"]."'";
    $result = $Con->query($selQry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data["complaint_subject"]; ?></td>
        <td><?php echo $data["complaint_content"]; ?></td>
        <td><?php echo $data["complaint_reply"] ?: "<em>Pending</em>"; ?></td>
        <td><a href="PostComplaint.php?did=<?php echo $data["complaint_id"]; ?>">Delete</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>

<?php include("Foot.php"); ?>
