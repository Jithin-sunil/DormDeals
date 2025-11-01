<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 950px;
            margin-top: 50px;
            margin-bottom: 60px;
        }
        .card {
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
        }
        .card-header h4 {
            margin: 0;
            font-weight: 600;
        }
        .table thead {
            background-color: #e9ecef;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .btn i {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Wishes List Card -->
    <div class="card shadow">
        <div class="card-header text-white text-center">
            <h4><i class="bi bi-stars"></i> Wishes List</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th style="width: 8%;"><i class="bi bi-hash"></i> Sl. No</th>
                            <th><i class="bi bi-bookmark-heart"></i> Wish Title</th>
                            <th><i class="bi bi-card-text"></i> Wish Description</th>
                            <th style="width: 20%;"><i class="bi bi-gear"></i> Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $selQry = "SELECT * FROM tbl_wish";
                    $result = $Con->query($selQry);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data["wish_title"]); ?></td>
                            <td><?php echo htmlspecialchars($data["wish_details"]); ?></td>
                            <td>
                                <a href="Wish.php?eid=<?php echo $data["wish_id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-reply-fill"></i> Reply
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                    if ($i === 0) {
                        echo '<tr><td colspan="4" class="text-muted"><i class="bi bi-emoji-frown"></i> No wishes found.</td></tr>';
                    }
                    ?>
