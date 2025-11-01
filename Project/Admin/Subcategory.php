<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$subcategory = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $category = $_POST["sel_category"];
    $subcategory = $_POST["txt_subcategory"];
    $eid = $_POST["txt_eid"];
    if ($eid == 0) {
        $insQry = "insert into tbl_subcategory(subcategory_name,category_id)values('" . $subcategory . "','" . $category . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Inserted Successfully");
            </script>
            <?php
        }
    } else {
        $upQry = "update tbl_subcategory set subcategory_name='" . $subcategory . "'  where subcategory_id=" . $eid;
        if ($Con->query($upQry)) {
            ?>
            <script>
                alert("Updated Successfully");
                window.location = "SubCategory.php";
            </script>
            <?php
        }
    }
}

if (isset($_GET["did"])) {
    $delQry = "delete from tbl_subcategory where subcategory_id=" . $_GET["did"];
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "SubCategory.php";
        </script>
        <?php
    }
}

if (isset($_GET["eid"])) {
    $seledit = "select * from tbl_subcategory where subcategory_id=" . $_GET["eid"];
    $editdata = $Con->query($seledit);
    $datarow = $editdata->fetch_assoc();
    $subcategory = $datarow["subcategory_name"];
    $eid = $datarow["subcategory_id"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Subcategory Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f4f6f9;
        }

        .container {
            max-width: 900px;
            margin-top: 50px;
            margin-bottom: 60px;
        }

        .card-header h4 {
            margin: 0;
        }

        .btn i {
            margin-right: 5px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Subcategory Registration Card -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white text-center">
                <h4><i class="bi bi-folder-plus"></i> Subcategory Registration</h4>
            </div>
            <div class="card-body">
                <form id="form1" name="form1" method="post" action="">
                    <div class="row mb-3">
                        <label for="sel_category" class="col-sm-3 col-form-label">Category <i class="bi bi-list-ul"></i></label>
                        <div class="col-sm-9">
                            <select name="sel_category" id="sel_category" class="form-select" required>
                                <option value="">Select</option>
                                <?php
                                $selQry = "select * from tbl_category";
                                $resOpt = $Con->query($selQry);
                                while ($dataOpt = $resOpt->fetch_assoc()) {
                                ?>
                                    <option value="<?php echo $dataOpt["category_id"] ?>" <?php if (isset($category) && $category == $dataOpt["category_id"]) echo "selected"; ?>>
                                        <?php echo htmlspecialchars($dataOpt["category_name"]) ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="txt_subcategory" class="col-sm-3 col-form-label">Subcategory <i class="bi bi-tags"></i></label>
                        <div class="col-sm-9">
                            <input type="text" name="txt_subcategory" id="txt_subcategory" class="form-control" value="<?php echo htmlspecialchars($subcategory); ?>" required />
                            <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>" />
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle-fill"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Subcategory List Card -->
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4><i class="bi bi-card-list"></i> Subcategory List</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-secondary">
                            <tr>
                                <th style="width: 10%;">SlNo</th>
                                <th>Subcategory</th>
                                <th>Category</th>
                                <th style="width: 25%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $selQry = "select * from tbl_subcategory s inner join tbl_category c on s.category_id=c.category_id";
                            $result = $Con->query($selQry);
                            $i = 0;
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                            ?>
                                <tr>
                                    <td><?php echo $i ?></td>
                                    <td><?php echo htmlspecialchars($data["subcategory_name"]) ?></td>
                                    <td><?php echo htmlspecialchars($data["category_name"]) ?></td>
                                    <td>
                                        <a href="subcategory.php?did=<?php echo $data["subcategory_id"] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this subcategory?');">
                                            <i class="bi bi-trash-fill"></i> Delete
                                        </a>
                                        <a href="subcategory.php?eid=<?php echo $data["subcategory_id"] ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-fill"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            }
                            if ($i === 0) {
                                echo '<tr><td colspan="4" class="text-muted">No subcategories found.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
include("Foot.php");
?>
