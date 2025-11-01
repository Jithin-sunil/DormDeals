

<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

$place = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $district = $_POST["sel_district"];
    $place = $_POST['txt_place'];
    $eid = $_POST["txt_eid"];

    if ($eid == 0) {
        $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES ('$place', '$district')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Inserted Successfully');</script>";
        }
    } else {
        $UpQry = "UPDATE tbl_place SET place_name='$place' WHERE place_id=$eid";
        if ($Con->query($UpQry)) {
            echo "<script>alert('Updated Successfully'); window.location='Place.php';</script>";
        }
    }
}

if (isset($_GET["bid"])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id=" . $_GET["bid"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Place.php';</script>";
    }
}

if (isset($_GET["eid"])) {
    $seledit = "SELECT * FROM tbl_place WHERE place_id=" . $_GET["eid"];
    $editdata = $Con->query($seledit);
    $datarow = $editdata->fetch_assoc();
    $place = $datarow["place_name"];
    $eid = $datarow["place_id"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Main container -->
<div class="container mt-5">

    <!-- Narrow wrapper for content -->
    <div class="w-75 mx-auto">

        <!-- Place Registration Form -->
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white text-center">
                <h4><i class="fas fa-map-marker-alt"></i> Place Registration</h4>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="sel_district" class="form-label">Select District</label>
                        <select name="sel_district" id="sel_district" class="form-select" required>
                            <option value="">-- Select District --</option>
                            <?php
                            $selQry = "SELECT * FROM tbl_district";
                            $reslt = $Con->query($selQry);
                            while ($dataopt = $reslt->fetch_assoc()) {
                                $selected = ($dataopt["district_id"] == @$_POST['sel_district']) ? "selected" : "";
                                ?>
                                <option value="<?php echo $dataopt["district_id"] ?>" <?php echo $selected; ?>>
                                    <?php echo $dataopt["district_name"] ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="txt_place" class="form-label">Place Name</label>
                        <input type="text" class="form-control" name="txt_place" id="txt_place" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" value="<?php echo $place; ?>" required>
                        <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>">
                    </div>

                    <div class="text-center">
                        <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success px-4">
                            <i class="fas fa-check-circle"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Place List -->
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4><i class="fas fa-list"></i> Place List</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-secondary">
                            <tr>
                                <th>Sl.No</th>
                                <th>Place Name</th>
                                <th>District Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $selQury = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
                        $result = $Con->query($selQury);
                        $i = 0;
                        while ($data = $result->fetch_assoc()) {
                            $i++;
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $data["place_name"]; ?></td>
                                <td><?php echo $data["district_name"]; ?></td>
                                <td class="action-buttons">
                                    <a href="Place.php?eid=<?php echo $data["place_id"]; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="Place.php?bid=<?php echo $data["place_id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete?')">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                        if ($i === 0) {
                            echo '<tr><td colspan="4">No places found.</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div> <!-- End narrow wrapper -->

</div> <!-- End main container -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Foot.php");
?>
