<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';

function sendMail($toEmail, $subject, $bodyContent) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dormdeals1992@gmail.com'; 
        $mail->Password = 'lqjo lpwm hvne szjs';   
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('dormdeals1992@gmail.com', 'Dorm Deals');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyContent;

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

if (isset($_GET["aid"])) {
    $upQry = "UPDATE tbl_user SET user_status=1 WHERE user_id='" . $_GET["aid"] . "'";
    if ($Con->query($upQry)) {
        $res = $Con->query("SELECT user_email, user_name FROM tbl_user WHERE user_id='" . $_GET["aid"] . "'");
        $row = $res->fetch_assoc();
        $email = $row["user_email"];
        $name  = $row["user_name"];
        $subject = "Student Registration Accepted";
        $body = "
        <h2>Congratulations, $name!</h2>
        <p>Your student registration has been <b style='color:green;'>ACCEPTED</b>.</p>
        <p>You can now log in and start using our services.</p>
        <p>Best regards,<br>Dorm Deals Team</p>";

        sendMail($email, $subject, $body);
        ?>
        <script>
            alert("Student Accepted & Email Sent");
            window.location = "StudentList.php";
        </script>
        <?php
    }
}

if (isset($_GET["rid"])) {
    $upQry = "UPDATE tbl_user SET user_status=2 WHERE user_id='" . $_GET['rid'] . "'";
    if ($Con->query($upQry)) {
        $res = $Con->query("SELECT user_email, user_name FROM tbl_user WHERE user_id='" . $_GET["rid"] . "'");
        $row = $res->fetch_assoc();
        $email = $row["user_email"];
        $name  = $row["user_name"];

        $subject = "Student Registration Rejected";
        $body = "
        <h2>Hello, $name</h2>
        <p>We regret to inform you that your student registration has been <b style='color:red;'>REJECTED</b>.</p>
        <p>If you believe this is a mistake, please contact support.</p>
        <p>Best regards,<br>Dorm Deals Team</p>";

        sendMail($email, $subject, $body);
        ?>
        <script>
            alert("Student Rejected & Email Sent");
            window.location = "StudentList.php";
        </script>
        <?php
    }
}
?>


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title>Students List</title>

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Styling -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            color: #343a40;
        }

        table {
            width: 95%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        table, th, td {
            border: 1px solid #dee2e6;
        }

        th, td {
            padding: 14px 12px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #343a40;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        img {
            border-radius: 8px;
            object-fit: cover;
        }

        .action-btn {
            display: inline-block;
            margin: 5px;
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .accept-btn {
            background-color: #28a745;
        }

        .accept-btn:hover {
            background-color: #218838;
        }

        .reject-btn {
            background-color: #dc3545;
        }

        .reject-btn:hover {
            background-color: #c82333;
        }

        .fa-check, .fa-times {
            margin-right: 6px;
        }

        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }

            .action-btn {
                padding: 6px 10px;
                font-size: 12px;
            }

            img {
                width: 70px;
                height: 70px;
            }
        }
    </style>
</head>

<body>

<h1>Students List</h1>

<table>
    <tr>
        <th>Sl. No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Gender</th>
        <th>DOB</th>
        <th>District</th>
        <th>Place</th>
        <th>Photo</th>
        <th>Action</th>
    </tr>

    <?php
    $selQry = "SELECT * FROM tbl_user c 
                INNER JOIN tbl_place p ON c.place_id = p.place_id 
                INNER JOIN tbl_district d ON d.district_id = p.district_id";
    $result = $Con->query($selQry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $data["user_name"] ?></td>
            <td><?php echo $data["user_email"] ?></td>
            <td><?php echo $data["user_contact"] ?></td>
            <td><?php echo $data["user_address"] ?></td>
            <td><?php echo $data["user_gender"] ?></td>
            <td><?php echo $data["user_dob"] ?></td>
            <td><?php echo $data["district_name"] ?></td>
            <td><?php echo $data["place_name"] ?></td>
            <td>
                <img src="../Assets/Files/UserPhotos/<?php echo $data["user_photo"] ?>" width="100" height="100" />
            </td>
            <td>
                <a href="StudentList.php?aid=<?php echo $data["user_id"] ?>" class="action-btn accept-btn" title="Accept Student">
                    <i class="fas fa-check"></i> Accept
                </a>
                <a href="StudentList.php?rid=<?php echo $data["user_id"] ?>" class="action-btn reject-btn" title="Reject Student">
                    <i class="fas fa-times"></i> Reject
                </a>
            </td>
        </tr>
        <?php
    }
    ?>
</table>

</body>
</html>

<?php
include("Foot.php");
?>
