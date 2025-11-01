<?php 
include("../Assets/Connection/Connection.php");
include("Head.php");

$type = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $type = $_POST["txt_type"];
    $eid = $_POST["txt_eid"];
    if ($eid == 0) {
        $insQry = "INSERT INTO tbl_type(type_name) VALUES ('".$type."')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Inserted Successfully');</script>";
        }
    } else {
        $UpQry = "UPDATE tbl_type SET type_name='".$type."' WHERE type_id=".$eid;
        if ($Con->query($UpQry)) {
            echo "<script>alert('Updated Successfully'); window.location='Type.php';</script>";
        }
    }
}

if (isset($_GET["cid"])) {
    $delQry = "DELETE FROM tbl_type WHERE type_id=".$_GET["cid"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Type.php';</script>";
    }
}

if (isset($_GET["eid"])) {
    $seledit = "SELECT * FROM tbl_type WHERE type_id=".$_GET["eid"];
    $editdata = $Con->query($seledit);
    $datarow = $editdata->fetch_assoc();
    $type = $datarow["type_name"];
    $eid = $datarow["type_id"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Type Management</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Inter', sans-serif;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
            margin-bottom: 60px;
        }
        .card-header h4 {
            margin: 0;
        }
        .btn i {
            margin-right: 5px;
        }
        .table td, .table th {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Type Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
            <h4><i class="bi bi-pencil-square"></i> Type Registration</h4>
        </div>
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="mb-3">
                    <label for="txt_type" class="form-label">Type Name</label>
                    <input type="text" class="form-control" name="txt_type" id="txt_type" value="<?php echo $type; ?>" required />
                    <input required type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>" />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill"></i> Submit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Type List Card -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white text-center">
            <h4><i class="bi bi-list-ul"></i> Type List</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th style="width: 10%;">Sl. No</th>
                            <th>Type Name</th>
                            <th style="width: 25%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $selQry = "SELECT * FROM tbl_type";
                    $result = $Con->query($selQry);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data["type_name"]); ?></td>
                            <td>
                                <a href="Type.php?eid=<?php echo $data["type_id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <a href="Type.php?cid=<?php echo $data["type_id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this type?');">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                    if ($i === 0) {
                        echo '<tr><td colspan="3" class="text-muted">No types found.</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include("Foot.php"); ?>
