	<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
ob_start();
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
          /* background-color: #a58383ff; */
            color: #333;
        }

        h1 {
            text-align: center;
            font-weight: 600;
            margin-top: 40px;
            color: #2f3640;
        }

        .cart-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .column-labels {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #e1e1e1;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            color: #888;
        }

        .product {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 15px;
        }

        .product-image img {
            width: 80px;
            border-radius: 8px;
        }

        .product-details {
            flex: 2;
            padding: 0 20px;
        }

        .product-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .product-description {
            font-size: 14px;
            color: #888;
        }

        .product-price,
        .product-line-price {
            width: 100px;
            text-align: center;
            font-weight: 500;
        }

        .product-removal {
            width: 100px;
            text-align: center;
        }

        .remove-product {
            padding: 8px 12px;
            background-color: #e74c3c;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .remove-product:hover {
            background-color: #c0392b;
        }

        .totals {
            text-align: right;
            margin-top: 30px;
            font-size: 18px;
            font-weight: 500;
        }

        .totals label {
            margin-right: 20px;
        }

        .checkout {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 30px;
            font-size: 18px;
            background-color: #27ae60;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .checkout:hover {
            background-color: #1e8449;
        }

        input[type="date"] {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 20px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .column-labels, .product {
                flex-direction: column;
                align-items: flex-start;
            }

            .product-price,
            .product-line-price,
            .product-removal {
                width: 100%;
                margin-top: 10px;
                text-align: left;
            }

            .product-details {
                padding: 10px 0;
            }

            .totals {
                text-align: center;
            }
        }
    </style>
</head>
<?php
        if (isset($_POST["btn_checkout"])) {                 
                 $amt = $_POST["carttotalamt"];
                $selC = "select * from tbl_booking where user_id='" .$_SESSION["uid"]. "'and booking_status='0'";
                $rs = $Con->query($selC);
                $row=$rs->fetch_assoc();

                

                $address=$_POST['txtaddress'];
                
               $upQry1 = "update tbl_booking set booking_date= curdate(),booking_amount='".$amt."',booking_status='1',booking_address='".$address."' where booking_id='" .$row["booking_id"]. "'";
				
				$upQry2 = "update tbl_cart set cart_status='1' where booking_id='" .$row["booking_id"]. "'";
                if($Con->query($upQry2) && $data=$Con->query($upQry1))
                {
					$_SESSION['bid'] = $row['booking_id'];
						?>
							<script>
                                alert('Request Send')
                           window.location="Payment.php";
                            </script>
                        <?php
                }
        }
    ?>
<body onload="recalculateCart()">
<div class="cart-container">
    <h1>Your Cart</h1>
    <div class="column-labels">
        <div class="product-image">Image</div>
        <div class="product-details">Details</div>
        <div class="product-price">Price</div>
        <div class="product-removal">Remove</div>
        <div class="product-line-price">Total</div>
    </div>

    <form method="post">
        <div class="shopping-cart">
            <?php                
                $sel = "select * from tbl_booking b inner join tbl_cart c on c.booking_id=b.booking_id where b.user_id='" .$_SESSION["uid"]. "' and booking_status='0' and cart_status=0";
                $res = $Con->query($sel);
                while ($row=$res->fetch_assoc()) {
                    $selPr = "select * from tbl_product m inner join tbl_subcategory s on s.subcategory_id=m.subcategory_id inner join tbl_category c on c.category_id=s.category_id where m.product_id='" .$row["product_id"]. "'";
                    $respr = $Con->query($selPr);
                    if($data=$respr->fetch_assoc()) {
            ?>
            <div class="product">
                <div class="product-image">
                    <img src="../Assets/Files/ProductPhotos/<?php echo $data["product_photo"] ?>" />
                </div>
                <div class="product-details">
                    <div class="product-title"><?php echo $data["product_title"] ?></div>
                    <p class="product-description">
                        <?php echo $data["category_name"] ?> <br>
                        <?php echo $data["subcategory_name"] ?>
                    </p>
                </div>
                <div class="product-price"><?php echo $data["product_price"] ?></div>
                <div class="product-removal">
                    <button class="remove-product" value="<?php echo $row["cart_id"] ?>">Remove</button>
                </div>
                <div class="product-line-price">
                    <?php
                        $pr = $data["product_price"];
                        $qty = $row["cart_qty"];
                        $tot = (int)$pr * (int)$qty;
                        echo $tot;
                    ?>
                </div>
            </div>
            <?php } } ?>
        </div>

        <div class="totals">
            <div class="totals-item">
                <label>Grand Total:</label>
                <span class="totals-value" id="cart-total">0</span>
                <input type="hidden" id="cart-totalamt" name="carttotalamt" value=""/>
                    </div>
          
             <div>
                <label for="txtaddress">Delivery Address: </label>
                <?php
                $selQry65456="select * from tbl_user  where user_id='".$_SESSION["uid"]."'";
$result65765=$Con->query($selQry65456);
$data56=$result65765->fetch_assoc();
                ?>
                <textarea type="text" name="txtaddress" required  ><?php echo $data56['user_address'] ?></textarea>
            </div>
            <button type="submit" class="checkout" name="btn_checkout">Book Now</button>
        </div>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script>
    var fadeTime = 300;

    $(".product-quantity input").change(function () {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxCart.php?action=Update&id=" + this.id + "&qty=" + this.value
        });
        updateQuantity(this);
    });

    $(".product-removal button").click(function () {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxCart.php?action=Delete&id=" + this.value
        });
        removeItem(this);
    });

    function recalculateCart() {
        var subtotal = 0;
        $(".product").each(function () {
            subtotal += parseFloat($(this).children(".product-line-price").text());
        });

        var total = subtotal;
        $(".totals-value").fadeOut(fadeTime, function () {
            $("#cart-total").html(total.toFixed(2));
            document.getElementById("cart-totalamt").value = total.toFixed(2);
            $(".totals-value").fadeIn(fadeTime);
        });
    }

    function updateQuantity(quantityInput) {
        var productRow = $(quantityInput).closest(".product");
        var price = parseFloat(productRow.find(".product-price").text());
        var quantity = $(quantityInput).val();
        var linePrice = price * quantity;
        productRow.find(".product-line-price").fadeOut(fadeTime, function () {
            $(this).text(linePrice.toFixed(2));
            recalculateCart();
            $(this).fadeIn(fadeTime);
        });
    }

    function removeItem(removeButton) {
        var productRow = $(removeButton).closest(".product");
        productRow.slideUp(fadeTime, function () {
            productRow.remove();
            recalculateCart();
        });
    }
</script>
</body>
</html>
<?php
include("Foot.php");
ob_flush();
?>


