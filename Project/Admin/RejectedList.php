<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Rejected Students List</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">

<style>
    /* Reset some basics */
    body, h1, table {
        margin: 0;
        padding: 0;
    }

    body {
         font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
        color: #0c0c0cff;
    }

    h1 {
        text-align: center;
        font-weight: 500;
        font-size: 2.5rem;
        margin-bottom: 30px;
        color: #151616ff;
    }

    table {
        width: 95%;
        margin: 30px auto;
        border-collapse: collapse;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        background-color: #fff;
    }

    thead {
        background-color: #1f2121ff;
        color: white;
    }

    thead th {
        padding: 15px 10px;
        text-align: center;
        font-weight: 600;
        font-size: 1rem;
    }

    tbody tr {
        border-bottom: 1px solid #bfbfbfff;
        transition: background-color 0.3s ease;
    }

    tbody tr:hover {
        background-color: #a09f9fff;
    }

    tbody td {
        padding: 12px 10px;
        text-align: center;
        font-size: 0.95rem;
        vertical-align: middle;
        word-break: break-word;
    }

    /* Add vertical borders between columns */
    thead th, tbody td {
        border-right: 1px solid #bfbfbf;
    }

    thead th:last-child, tbody td:last-child {
        border-right: none;
    }

    /* For images */
    tbody img {
        border-radius: 8px;
        max-width: 120px;
        max-height: 120px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        display: block;
        margin: 0 auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
        table, thead, tbody, tr, th, td {
            display: block;
        }

        thead tr {
            position: absolute;
            top: -9999px;
            left: -9999px;
        }

        tbody tr {
            margin: 20px;
            border: 1px solid #a09e9eff;
            border-radius: 8px;
            padding: 15px;
            background: white;
        }

        tbody td {
            text-align: right;
            padding-left: 50%;
            position: relative;
            border-right: none; /* remove vertical borders on mobile */
        }

        tbody td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 45%;
            padding-left: 15px;
            font-weight: 700;
            text-align: left;
            color: #090909ff;
        }

        tbody img {
            max-width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
    }
</style>
</head>

<body>

<h1>Rejected Students List</h1>

<table>
  <thead>
    <tr>
      <th>Slno</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Address</th>
      <th>Gender</th>
      <th>DOB</th>
      <th>District</th>
      <th>Place</th>
      <th>Photo</th>
    </tr>
  </thead>
  <tbody>
  <?php
   $selQry="select * from tbl_user c inner join tbl_place p on c.place_id= p.place_id inner join tbl_district d on d.district_id=p.district_id where user_status=2";
   $result=$Con->query($selQry);
   $i=0;
   while($data=$result->fetch_assoc())
   {
       $i++;
  ?>
    <tr>
      <td data-label="Slno"><?php echo $i?></td>
      <td data-label="Name"><?php echo htmlspecialchars($data["user_name"]); ?></td>
      <td data-label="Email"><?php echo htmlspecialchars($data["user_email"]); ?></td>
      <td data-label="Contact"><?php echo htmlspecialchars($data["user_contact"]); ?></td>
      <td data-label="Address"><?php echo htmlspecialchars($data["user_address"]); ?></td>
      <td data-label="Gender"><?php echo htmlspecialchars($data["user_gender"]); ?></td>
      <td data-label="DOB"><?php echo htmlspecialchars($data["user_dob"]); ?></td>
      <td data-label="District"><?php echo htmlspecialchars($data["district_name"]); ?></td>
      <td data-label="Place"><?php echo htmlspecialchars($data["place_name"]); ?></td>
      <td data-label="Photo"><img src="../Assets/Files/UserPhotos/<?php echo htmlspecialchars($data["user_photo"]); ?>" alt="User Photo" /></td>
    </tr>
   <?php
    }
   ?>
  </tbody>
</table>

</body>
</html>

<?php
include("Foot.php");
?>
