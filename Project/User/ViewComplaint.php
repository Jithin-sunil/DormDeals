<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

$selQry = " SELECT  *
    FROM tbl_complaint c 
    JOIN tbl_product p ON c.product_id = p.product_id 
    JOIN tbl_user u ON c.user_id = u.user_id 
    WHERE p.user_id = '".$_SESSION["uid"]."' 
    ORDER BY c.complaint_id DESC ";

$result = $Con->query($selQry);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>View Complaints</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f8ff;
            padding: 20px;
        }
        h1 {
            text-align: center;
            font-family: 'Poppins', sans-serif;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #24715d;
            color: white;
        }
        .reply-link {
            color: #007BFF;
            text-decoration: none;
        }
        .reply-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>Complaints for Your Products</h1>

<?php if ($result->num_rows > 0) { ?>
<table>
    <tr>
        <th>Sl. No</th>
        <th>Product</th>
        <th>User</th>
        <th>Subject</th>
        <th>Complaint</th>
        <th>Reply</th>
        <th>Action</th>
    </tr>
    <?php 
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data["product_title"] ?></td>
        <td><?php echo $data["user_name"] ?></td>
        <td><?php echo $data["complaint_subject"] ?></td>
        <td><?php echo $data["complaint_content"] ?></td>
        <td>
            <?php echo $data["complaint_reply"] ? $data["complaint_reply"] : "<em>Pending</em>"; ?>
        </td>
        <td>
            <?php if (!$data["complaint_reply"]) { ?>
                <a class="reply-link" href="Reply.php?id=<?php echo $data['complaint_id']; ?>">Reply</a>
            <?php } else { ?>
                <em>Replied</em>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
<?php } else { ?>
    <p style="text-align:center;">No complaints found for your products.</p>
<?php } ?>

</body>
</html>

<?php include("Foot.php"); ?>
