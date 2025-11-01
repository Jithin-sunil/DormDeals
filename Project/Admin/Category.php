

<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

$category = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $category = $_POST["txt_category"];
    $eid = $_POST["txt_eid"];

    if ($eid == 0) {
        $insQry = "INSERT INTO tbl_category(category_name) VALUES ('" . $category . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Inserted Successfully');</script>";
        }
    } else {
        $UpQry = "UPDATE tbl_category SET category_name='" . $category . "' WHERE category_id=" . $eid;
        if ($Con->query($UpQry)) {
            echo "<script>alert('Updated Successfully'); window.location='Category.php';</script>";
        }
    }
}

if (isset($_GET["cid"])) {
    $delQry = "DELETE FROM tbl_category WHERE category_id=" . $_GET["cid"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Category.php';</script>";
    }
}

if (isset($_GET["eid"])) {
    $seledit = "SELECT * FROM tbl_category WHERE category_id=" . $_GET["eid"];
    $editdata = $Con->query($seledit);
    $datarow = $editdata->fetch_assoc();
    $category = $datarow["category_name"];
    $eid = $datarow["category_id"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (for icons in buttons) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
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
    <!-- Category Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
            <h4><i class="bi bi-pencil-square"></i> Category Registration</h4>
        </div>
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="mb-3">
                    <label for="txt_category" class="form-label">Category Name</label>
                    <input type="text" class="form-control" name="txt_category" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_category" value="<?php echo $category; ?>" required />
                    <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>" />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill"></i> Submit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category List Card -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white text-center">
            <h4><i class="bi bi-list-ul"></i> Category List</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th style="width: 10%;">Sl. No</th>
                            <th>Category Name</th>
                            <th style="width: 25%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $selQry = "SELECT * FROM tbl_category";
                    $result = $Con->query($selQry);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data["category_name"]); ?></td>
                            <td>
                                <a href="Category.php?eid=<?php echo $data["category_id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <a href="Category.php?cid=<?php echo $data["category_id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?');">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                    if ($i === 0) {
                        echo '<tr><td colspan="3" class="text-muted">No categories found.</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS (Optional for responsive behavior) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include("Foot.php"); ?>
