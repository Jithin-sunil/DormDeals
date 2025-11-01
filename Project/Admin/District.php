<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

$district = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $district = $_POST["txt_district"];
    $eid = $_POST["txt_eid"];
    $selQry = "SELECT * FROM tbl_district WHERE district_name='" . $district . "'";
    $row = $Con->query($selQry);
    if ($datarow = $row->fetch_assoc()) {
        echo "<script>alert('District name already existing');</script>";
    } else {
        if ($eid == 0) {
            $insQry = "INSERT INTO tbl_district(district_name) VALUES ('" . $district . "')";
            if ($Con->query($insQry)) {
                echo "<script>alert('Inserted Successfully');</script>";
            }
        } else {
            $UpQry = "UPDATE tbl_district SET district_name='" . $district . "' WHERE district_id=" . $eid;
            if ($Con->query($UpQry)) {
                echo "<script>alert('Updated Successfully'); window.location='District.php';</script>";
            }
        }
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id=" . $_GET["did"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='District.php';</script>";
    }
}

if (isset($_GET["eid"])) {
    $seledit = "SELECT * FROM tbl_district WHERE district_id=" . $_GET["eid"];
    $editdata = $Con->query($seledit);
    $datarow = $editdata->fetch_assoc();
    $district = $datarow["district_name"];
    $eid = $datarow["district_id"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>District Registration</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 700px;
            margin-top: 50px;
        }
        .action-buttons a {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- District Form -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
            <h4><i class="bi bi-building-fill-add me-2"></i>District Registration</h4>
        </div>
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="mb-3">
                    <label for="txt_district" class="form-label">District Name</label>
                    <input required type="text" class="form-control" name="txt_district"title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_district" value="<?php echo $district; ?>" required>
                    <input required type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>">
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill me-1"></i>Submit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- District List -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white text-center">
            <h4><i class="bi bi-list-ul me-2"></i>District List</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Sl.No</th>
                        <th>District</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selQry = "SELECT * FROM tbl_district";
                    $result = $Con->query($selQry);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data["district_name"]; ?></td>
                            <td class="action-buttons">
                                <a href="District.php?eid=<?php echo $data["district_id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="District.php?did=<?php echo $data["district_id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this district?');">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                    if ($i === 0) {
                        echo '<tr><td colspan="3">No districts found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Foot.php");
?>

