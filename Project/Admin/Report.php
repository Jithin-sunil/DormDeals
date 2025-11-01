<?php

/* =========================================================
 *  DormDeals – Admin Report
 *  Tables used: tbl_user, tbl_product, tbl_booking,
 *               tbl_category, tbl_subcategory, tbl_complaint
 * ======================================================== */
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
/* ---------- 1.  TOP-LINE KPI CARDS ---------------------- */
$total_users      = $Con->query("SELECT COUNT(*) AS c FROM tbl_user")->fetch_assoc()['c'];
$total_products   = $Con->query("SELECT COUNT(*) AS c FROM tbl_product")->fetch_assoc()['c'];
$total_sales      = $Con->query("SELECT SUM(booking_amount) AS s FROM tbl_booking WHERE booking_status > 1")->fetch_assoc()['s'] ?: 0;
$total_bookings   = $Con->query("SELECT COUNT(*) AS c FROM tbl_booking WHERE booking_status > 1")->fetch_assoc()['c'];
$open_complaints  = $Con->query("SELECT COUNT(*) AS c FROM tbl_complaint WHERE complaint_status = 0")->fetch_assoc()['c'];

/* ---------- 2.  CHART DATA ------------------------------ */
/* 2a.  Sales line chart (daily revenue) */
$salesData = array();
$from = $to = '';
if (isset($_POST['btn_filter'])) {
    $from = $_POST['from_date'] ?? '';
    $to   = $_POST['to_date']   ?? '';
}
$sqlSales = "SELECT booking_date, SUM(booking_amount) AS daily_total
             FROM tbl_booking
             WHERE booking_status > 1 "
          . ($from && $to ? " AND booking_date BETWEEN '$from' AND '$to' " : "")
          . "GROUP BY booking_date ORDER BY booking_date";
$res = $Con->query($sqlSales);
while ($row = $res->fetch_assoc()) {
    $salesData[$row['booking_date']] = $row['daily_total'];
}

/* 2b.  Registration overview (users only – we have no shop/delivery tables) */
$regData = array(
    'Students' => $Con->query("SELECT COUNT(*) AS c FROM tbl_user")->fetch_assoc()['c']
);

/* 2c.  Products per category (pie) */
$catData = array();
$sqlCat = "SELECT c.category_name, COUNT(p.product_id) AS cnt
           FROM tbl_product p
           JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
           JOIN tbl_category c ON s.category_id = c.category_id
           GROUP BY c.category_id";
$res = $Con->query($sqlCat);
while ($row = $res->fetch_assoc()) {
    $catData[$row['category_name']] = $row['cnt'];
}

/* ---------- 3.  NEW REPORTS ----------------------------- */
/* 3a.  Most selling products (by qty in completed carts) */
$topProducts = array();
$sql = "SELECT pr.product_title, SUM(c.cart_qty) AS qty
        FROM tbl_cart c
        JOIN tbl_product pr ON c.product_id = pr.product_id
        JOIN tbl_booking b ON c.booking_id = b.booking_id
        WHERE b.booking_status > 1
        GROUP BY pr.product_id
        ORDER BY qty DESC
        LIMIT 5";
$res = $Con->query($sql);
while ($row = $res->fetch_assoc()) {
    $topProducts[] = $row;
}

/* 3b.  Complaints pending reply */
$pendingComplaints = array();
$sql = "SELECT cm.complaint_subject, cm.complaint_content, u.user_name
        FROM tbl_complaint cm
        JOIN tbl_user u ON cm.user_id = u.user_id
        WHERE cm.complaint_status = 0";
$res = $Con->query($sql);
while ($row = $res->fetch_assoc()) {
    $pendingComplaints[] = $row;
}

/* 3c.  District-wise user count */
$districtUsers = array();
$sql = "SELECT d.district_name, COUNT(u.user_id) AS c
        FROM tbl_user u
        JOIN tbl_place p ON u.place_id = p.place_id
        JOIN tbl_district d ON p.district_id = d.district_id
        GROUP BY d.district_id
        ORDER BY c DESC";
$res = $Con->query($sql);
while ($row = $res->fetch_assoc()) {
    $districtUsers[$row['district_name']] = $row['c'];
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>DormDeals – Admin Report</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f7f7f7;}
    h3,h4{color:#333;}
    .card{background:#fff;margin-bottom:20px;border-radius:6px;box-shadow:0 0 4px rgba(0,0,0,.1);}
    table{width:100%;border-collapse:collapse;margin-top:10px;}
    th,td{padding:8px 12px;border:1px solid #ddd;text-align:left;}
    th{background:#eee;}
    canvas{max-height:300px;}
</style>
</head>
<body>

<h3>Admin Dashboard</h3>

<!-- KPI Cards -->
<div class="card">
<table width="100%">
    <tr align="center">
        <td><strong>Total Students</strong><br><?= $total_users ?></td>
        <td><strong>Listed Products</strong><br><?= $total_products ?></td>
        <td><strong>Completed Bookings</strong><br><?= $total_bookings ?></td>
        <td><strong>Total Sales</strong><br>₹ <?= number_format($total_sales,2) ?></td>
        <td><strong>Open Complaints</strong><br><?= $open_complaints ?></td>
    </tr>
</table>
</div>

<!-- Sales Line Chart + Filter -->
<div class="card">
<h4>Daily Sales Revenue</h4>
<form method="post">
    From <input type="date" name="from_date" value="<?= htmlspecialchars($from) ?>">
    To   <input type="date" name="to_date"   value="<?= htmlspecialchars($to) ?>">
    <button name="btn_filter">Filter</button>
</form>
<canvas id="salesChart"></canvas>
</div>

<!-- Registration & Category charts -->
<div class="card">
<table width="100%">
    <tr valign="top">
        <td width="50%">
            <h4>Student Registrations</h4>
            <canvas id="regChart"></canvas>
        </td>
        <td width="50%">
            <h4>Products by Category</h4>
            <canvas id="catChart"></canvas>
        </td>
    </tr>
</table>
</div>

<!-- NEW REPORT TABLES -->
<div class="card">
<h4>Top 5 Selling Products (by quantity)</h4>
<table>
    <tr><th>Product</th><th>Units sold</th></tr>
    <?php foreach ($topProducts as $p): ?>
        <tr><td><?= htmlspecialchars($p['product_title']) ?></td><td><?= $p['qty'] ?></td></tr>
    <?php endforeach; ?>
</table>
</div>

<div class="card">
<h4>Complaints Awaiting Reply</h4>
<?php if (!$pendingComplaints): ?>
    <p style="color:green">No pending complaints – great job!</p>
<?php else: ?>
<table>
    <tr><th>Student</th><th>Subject</th><th>Details</th></tr>
    <?php foreach ($pendingComplaints as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['user_name']) ?></td>
            <td><?= htmlspecialchars($c['complaint_subject']) ?></td>
            <td><?= htmlspecialchars($c['complaint_content']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
</div>

<div class="card">
<h4>Students per District</h4>
<table>
    <tr><th>District</th><th>Students</th></tr>
    <?php foreach ($districtUsers as $d=>$c): ?>
        <tr><td><?= htmlspecialchars($d) ?></td><td><?= $c ?></td></tr>
    <?php endforeach; ?>
</table>
</div>

<!-- Chart.js code -->
<script>
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($salesData)) ?>,
        datasets: [{
            label: 'Daily Revenue ₹',
            data: <?= json_encode(array_values($salesData)) ?>,
            borderColor: 'rgba(75,192,192,1)',
            backgroundColor: 'rgba(75,192,192,0.2)',
            fill: true,
            tension: 0.3
        }]
    }
});

new Chart(document.getElementById('regChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($regData)) ?>,
        datasets: [{
            label: 'Count',
            data: <?= json_encode(array_values($regData)) ?>,
            backgroundColor: ['#36A2EB']
        }]
    }
});

new Chart(document.getElementById('catChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_keys($catData)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($catData)) ?>,
            backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40']
        }]
    }
});
</script>

</body>
</html>
<?php
include('Foot.php');
?>