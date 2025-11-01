<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");

$file = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $file = $_FILES["file_photo"]["name"];
    $tempphoto = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($tempphoto, "../Assets/Files/ProductPhotos/" . $file);
    $insQry = "INSERT INTO tbl_gallery(gallery_file, product_id) VALUES ('$file', '" . $_GET['pid'] . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
        alert('Inserted Successfully')
        window.location="Gallery.php?pid=".$_GET['pid'];
        </script>
        <?php

    }
}

if (isset($_GET["cid"])) {
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id=" . $_GET["cid"];
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Gallery.php?pid=" . $_GET['pid'] . "';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gallery</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        background-color: #7ac2abff;
        }
        .gallery-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
         .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
        .container {
            margin-top: 50px;
        }
        .table img {
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Upload to Gallery</h2>
    <form action="" method="post" enctype="multipart/form-data" class="border p-4 bg-white shadow-sm rounded">
        <div class="mb-3">
            <label for="file_photo" class="form-label">Select Image</label>
            <input type="file" name="file_photo" id="file_photo" class="form-control" required>
        </div>
        <div class="text-center">
            <input type="submit" name="btn_submit" id="btn_submit" value="Upload" class="btn btn-primary">
        </div>
    </form>

    <h3 class="text-center mt-5">Gallery Photos</h3>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Photo</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $selQry = "SELECT * FROM tbl_gallery WHERE product_id='" . $_GET["pid"] . "'";
            $result = $Con->query($selQry);
            $i = 0;
            while ($data = $result->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td>
                        <img src="../Assets/Files/ProductPhotos/<?php echo $data["gallery_file"]; ?>" alt="Gallery Image" class="gallery-img">
                    </td>
                    <td>
                        <a href="Gallery.php?cid=<?php echo $data["gallery_id"]; ?>&pid=<?php echo $_GET['pid']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this photo?')">Delete</a>
                    </td>
                </tr>
                <?php
            }
            if ($i === 0) {
                echo '<tr><td colspan="3" class="text-center">No photos found.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS Bundle (optional for interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include("Foot.php"); ?>
