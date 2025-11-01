<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

// ---------- Cancel Booking ----------
if (isset($_GET['cancelid'])) {
    $cancelId = $_GET['cancelid'];

    // update booking_status
    $Con->query("UPDATE tbl_booking SET booking_status=7 WHERE booking_id='$cancelId'");

    // update related cart items
    $Con->query("UPDATE tbl_cart SET cart_status=0 WHERE booking_id='$cancelId'");

    ?>
    <script>
        alert("Booking Cancelled Successfully!");
        window.location = "MyBooking.php";
    </script>
    <?php
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>My Bookings</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Poppins:wght@500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #7ac2abff;
            margin: 0;
            padding: 30px 15px;
        }

        h1 {
            text-align: center;
            font-family: 'Poppins', sans-serif;
            color: #161616ff;
            margin-bottom: 40px;
        }

        .booking-table {
            width: 90%;
            margin: 0 auto 40px auto;
            background: #f0ececff;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }

        .booking-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #27253fff;
        }

        .booking-table tr:last-child td {
            border-bottom: none;
        }

        .booking-table td:first-child {
            font-weight: bold;
            width: 180px;
            background-color: #e8e4e4ff;
        }

        .product-table {
            width: 100%;
            margin-top: 15px;
            border: 1px solid #ddd;
            border-collapse: collapse;
        }

        .product-table td {
            padding: 10px;
            font-size: 13px;
            border: 1px solid #eee;
        }

        .product-table img {
            height: 50px;
            width: 40px;
            object-fit: cover;
            border-radius: 5px;
        }

        .status {
            font-weight: bold;
            color: #2ecc71;
        }

        .status.cancelled {
            color: red;
        }

        .total-amount {
            font-weight: bold;
            font-size: 15px;
            color: #021420ff;
        }

        .cancel-btn {
            background: red;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>

<body>

<h1>My Bookings</h1>

<?php
$selQry = "SELECT * FROM tbl_booking WHERE user_id='" . $_SESSION["uid"] . "'";
$res = $Con->query($selQry);
while ($data = $res->fetch_assoc()) {
    ?>
    <table class="booking-table">
        <tr>
            <td>Booking Date</td>
            <td><?php echo $data['booking_date']; ?></td>
        </tr>
        <tr>
            <td>Booking Address</td>
            <td><?php echo $data['booking_address']; ?></td>
        </tr>
        <tr>
            <td>Booking Status</td>
            <td class="status <?php echo ($data['booking_status'] == 7) ? 'cancelled' : ''; ?>">
                <?php
                switch ($data['booking_status']) {
                    case 1: echo "Pending"; break;
                    case 2: echo "Payment Completed"; break;
                    case 3: echo "Packed"; break;
                    case 4: echo "Shipped"; break;
                    case 5: echo "Out For Delivery"; break;
                    case 6: echo "Delivered"; break;
                    case 7: echo "Cancelled"; break;
                    default: echo "Unknown";
                }
                ?>
            </td>
        </tr>

        <!-- ✅ Chat with Seller Row -->
        <?php
        // Get one seller ID for the chat link
        $getSellerQry = "SELECT DISTINCT p.user_id AS seller_id 
                        FROM tbl_cart c 
                        INNER JOIN tbl_product p ON p.product_id = c.product_id 
                        WHERE c.booking_id = '" . $data['booking_id'] . "' LIMIT 1";
        $sellerRes = $Con->query($getSellerQry);
        $sellerRow = $sellerRes->fetch_assoc();
        $sellerId = $sellerRow['seller_id'];
        ?>
        <tr>
            <td>Chat with Seller</td>
            <td>
                <?php if ($data['booking_status'] >= 2 && $data['booking_status'] < 7) { ?>
                    <a href="ChatU.php?rid=<?php echo $sellerId; ?>">Start Chat</a>
                <?php } else {
                    echo "Chat not available";
                } ?>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <?php
                $selCartQry = "SELECT c.*, p.*, s.*, ca.*, p.user_id AS seller_id 
                            FROM tbl_cart c 
                            INNER JOIN tbl_product p ON p.product_id = c.product_id 
                            INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id 
                            INNER JOIN tbl_category ca ON ca.category_id = s.category_id  
                            WHERE c.booking_id = '" . $data['booking_id'] . "'";
                $resCart = $Con->query($selCartQry);
                ?>
                <table class="product-table">
                    <tr>
                        <td>Image</td>
                        <td>Product Name</td>
                        <td>Description</td>
                        <td>Category</td>
                        <td>Subcategory</td>
                        <td>Price</td>
                        <td>Action</td>
                    </tr>
                    <?php while ($dataCart = $resCart->fetch_assoc()) { ?>
                        <tr>
                            <td><img src="../Assets/Files/ProductPhotos/<?php echo $dataCart['product_photo']; ?>" /></td>
                            <td><?php echo $dataCart['product_title']; ?></td>
                            <td><?php echo $dataCart['product_description']; ?></td>
                            <td><?php echo $dataCart['category_name']; ?></td>
                            <td><?php echo $dataCart['subcategory_name']; ?></td>
                            <td>₹<?php echo $dataCart['product_price']; ?></td>
                            <td>
                                <?php
                                if ($data['booking_status'] >= 2 && $data['booking_status'] < 6) {
                                    // Chat and Cancel
                                    ?>
                                    <a href="ChatU.php?rid=<?php echo $dataCart['seller_id'] ?>">Chat</a> |
                                    <a class="cancel-btn" href="MyBooking.php?cancelid=<?php echo $data['booking_id']; ?>"
                                       onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                                    <?php
                                } else if ($data['booking_status'] == 1) {
                                    // Only Cancel
                                    ?>
                                    <a class="cancel-btn" href="MyBooking.php?cancelid=<?php echo $data['booking_id']; ?>"
                                       onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                                    <?php
                                } else if ($data['booking_status'] == 6) {
                                    // Delivered → Complaint
                                    ?>
                                    <a href="PostComplaint.php?pid=<?php echo $dataCart['product_id'] ?>">Complaint</a>
                                    <?php
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </td>
        </tr>
        <tr>
            <td>Total Amount</td>
            <td class="total-amount">₹<?php echo $data['booking_amount']; ?></td>
        </tr>
    </table>
    <?php
}
?>

</body>
</html>

<?php include("Foot.php"); ?>
