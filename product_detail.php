<?php
session_start();
include "auth/config.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("شناسه محصول معتبر نیست.");
}
$id_p = (int)$_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id_p = ?");
mysqli_stmt_bind_param($stmt, "i", $id_p);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("محصول یافت نشد.");
}

$status = ($product["status"] == "available") ? "موجود" : "ناموجود";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION["user_id"])) {
        $message = "لطفا ابتدا وارد شوید!";
    } else {
        $user_id = (int)$_SESSION["user_id"];
        $quantity = (int)$_POST["quantity"];
        
        if ($quantity < 1) {
            $message = "تعداد باید حداقل 1 باشد!";
        } elseif ($quantity > $product["quantity"]) {
            $message = "تعداد بیشتر از موجودی!";
        } else {
            $insert = mysqli_prepare($conn, "INSERT INTO orders (user_id, product_id, quantity, status) VALUES (?, ?, ?, 'pending')");
            mysqli_stmt_bind_param($insert, "iii", $user_id, $id_p, $quantity);
            if (mysqli_stmt_execute($insert)) {
                mysqli_query($conn, "UPDATE products SET quantity = quantity - $quantity WHERE id_p = $id_p");
                $message = "✅ به سبد خرید اضافه شد!";
            } else {
                $message = "❌ خطا!";
            }
        }
    }
}

$related = mysqli_query($conn, "SELECT * FROM products WHERE id_p != $id_p LIMIT 4");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        header { background: #333; color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; }
        .logo a { color: white; text-decoration: none; font-size: 24px; }
        .logo span { color: #ff6b6b; }
        nav ul { display: flex; list-style: none; }
        nav ul li a { color: white; text-decoration: none; padding: 0 15px; }
        .cart-icon a { color: white; background: #ff6b6b; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .product-main { display: flex; gap: 40px; background: white; padding: 30px; border-radius: 10px; margin-bottom: 40px; flex-wrap: wrap; }
        .product-gallery { flex: 1; }
        .product-gallery img { width: 100%; border-radius: 10px; }
        .product-info { flex: 1; }
        .product-title { font-size: 28px; margin-bottom: 20px; }
        .product-price { font-size: 32px; color: #ff6b6b; font-weight: bold; margin: 20px 0; }
        .in-stock { color: green; font-weight: bold; }
        .product-description { margin: 20px 0; }
        .quantity-box { margin: 20px 0; display: flex; align-items: center; gap: 10px; }
        .qty-input { width: 80px; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .add-to-cart-btn { background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .message { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .success { background: #d4edda; color: green; }
        .error { background: #f8d7da; color: red; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .related-card { background: white; padding: 15px; border-radius: 10px; text-align: center; }
        .related-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 10px; }
        footer { background: #333; color: white; text-align: center; padding: 30px; margin-top: 50px; }
    </style>
</head>
<body>
<header>
    <div class="logo"><a href="index.php">فروشگاه <span>پارت</span></a></div>
    <nav><ul><li><a href="index.php">خانه</a></li><li><a href="products.php">محصولات</a></li></ul></nav>
    <div class="cart-icon"><a href="cart.php">🛒 سبد خرید</a></div>
</header>
<div class="container">
    <div class="product-main">
        <div class="product-gallery"><img src="uploads/<?php echo $product['image']; ?>"></div>
        <div class="product-info">
            <h1 class="product-title"><?php echo $product['name']; ?></h1>
            <div class="product-price"><?php echo number_format($product['price']); ?> تومان</div>
            <div class="product-stock">وضعیت: <span class="in-stock"><?php echo $status; ?></span> (<?php echo $product['quantity']; ?> عدد)</div>
            <div class="product-description"><h3>توضیحات:</h3><p><?php echo $product['description']; ?></p></div>
            <?php if($message): ?><div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>"><?php echo $message; ?></div><?php endif; ?>
            <form method="POST"><div class="quantity-box"><input type="number" class="qty-input" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>"></div><button class="add-to-cart-btn">🛒 افزودن به سبد خرید</button></form>
        </div>
    </div>
    <h2>محصولات مرتبط</h2>
    <div class="related-grid"><?php while($r = mysqli_fetch_assoc($related)): ?><div class="related-card"><a href="product_detail.php?id=<?php echo $r['id_p']; ?>"><img src="uploads/<?php echo $r['image']; ?>"><h3><?php echo $r['name']; ?></h3><p><?php echo number_format($r['price']); ?> تومان</p></a></div><?php endwhile; ?></div>
</div>
<footer><p>فروشگاه پارت - تمامی حقوق محفوظ است</p></footer>
</body>
</html>