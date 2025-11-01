<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

$selQry = "select * from tbl_complaint c inner join tbl_user u on c.user_id where c.complaint_id='" . $_GET["cid"] . "'";
$result = $Con->query($selQry);
$data = $result->fetch_assoc();

if (isset($_POST["btn_submit"])) {
    $reply = $_POST["txt_reply"];
    $UpQry = "update tbl_complaint set complaint_reply='" . $reply . "',complaint_status=1 where complaint_id='" . $_GET["cid"] . "'";
    if ($Con->query($UpQry)) {
?>
        <script>
            alert("Updated Successfully");
            window.location = "UserComplaint.php";
        </script>
<?php
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Complaint Reply</title>

    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        table {
            background: #fff;
            border-collapse: collapse;
            margin: auto;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 500px;
            border-radius: 10px;
            overflow: hidden;
        }

        table td {
            padding: 15px;
            font-size: 16px;
        }

        table tr:nth-child(odd) {
            background: #f9f9f9;
        }

        table tr:nth-child(even) {
            background: #ffffff;
        }

        table td:first-child {
            font-weight: bold;
            width: 40%;
            color: #555;
        }

        textarea {
            width: 95%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            resize: vertical;
        }

        input[type="submit"] {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            background-color: #28a745;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
        }

        #btn_cancel {
            background-color: #dc3545;
        }

        input[type="submit"]:hover {
            opacity: 0.9;
        }

        .icon {
            margin-right: 8px;
            color: #007bff;
        }
    </style>
</head>

<body>

    <h1><i class="fas fa-comment-dots icon"></i>Complaint Reply</h1>

    <form id="form1" name="form1" method="post" action="">
        <table border="0">
            <tr>
                <td><i class="fas fa-heading icon"></i>Subject</td>
                <td><?php echo $data["complaint_subject"] ?></td>
            </tr>
            <tr>
                <td><i class="fas fa-file-alt icon"></i>Complaint</td>
                <td><?php echo $data["complaint_content"] ?></td>
            </tr>
            <tr>
                <td><i class="fas fa-reply icon"></i>Reply</td>
                <td>
                    <textarea required name="txt_reply" id="txt_reply" cols="45" rows="5"></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                    <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" />
                </td>
            </tr>
        </table>
    </form>
</body>

</html>

<?php
include("Foot.php");
?>
