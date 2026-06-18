<?php
session_start();
include "auth/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = mysqli_query($conn, "SELECT orders.*, products.name, products.price, products.image 
                                   FROM orders 
                                   JOIN products ON orders.product_id = products.id_p 
                                   WHERE orders.user_id = $user_id AND orders.status = 'pending'");

$total = 0;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سبد خرید</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { max-width: 1000px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background: #333; color: white; }
        .total { font-size: 24px; font-weight: bold; margin-top: 20px; text-align: left; }
        .btn { background: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
<header><h1>سبد خرید</h1></header>
<div class="container">
    <h2>🛒 سبد خرید شما</h2>
    <table>
        <tr><th>محصول</th><th>قیمت</th><th>تعداد</th><th>جمع</th></tr>
        <?php while($item = mysqli_fetch_assoc($cart_items)): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <tr><td><?php echo $item['name']; ?></td><td><?php echo number_format($item['price']); ?> تومان</td><td><?php echo $item['quantity']; ?></td><td><?php echo number_format($subtotal); ?> تومان</td></tr>
        <?php endwhile; ?>
    </table>
    <div class="total">جمع کل: <?php echo number_format($total); ?> تومان</div>
    <a href="checkout.php" class="btn">نهایی کردن خرید</a>
</div>
</body>
</html>