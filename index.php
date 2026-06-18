<?php
session_start();
include "auth/config.php";

// دریافت محصولات
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id_p DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فروشگاه پارت</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma, sans-serif; background: #f5f5f5; }
        header { background: #333; color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo a { color: white; text-decoration: none; font-size: 24px; font-weight: bold; }
        .logo span { color: #ff6b6b; }
        nav ul { display: flex; list-style: none; }
        nav ul li a { color: white; text-decoration: none; padding: 0 15px; }
        .cart-icon a { color: white; background: #ff6b6b; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .hero { background:green; color: white; text-align: center; padding: 80px; }
        .hero h1 { font-size: 48px; margin-bottom: 20px; }
        .btn { background: #ff6b6b; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .section-title { font-size: 28px; margin-bottom: 30px; text-align: center; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
        .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s; }
        .product-card img { width: 100%; height: 200px; object-fit: cover; }
        .product-card h3 { padding: 15px; font-size: 18px; }
        .product-card .price { padding: 0 15px; color: #ff6b6b; font-size: 20px; font-weight: bold; }
        .product-card .btn-buy { display: block; margin: 15px; padding: 10px; background: #667eea; color: white; text-decoration: none; text-align: center; border-radius: 5px; }
        footer { background: #333; color: white; text-align: center; padding: 30px; margin-top: 50px; }
        .footer-links a { color: white; text-decoration: none; margin: 0 10px; }
        @media (max-width: 768px) { header { flex-direction: column; gap: 15px; } .hero h1 { font-size: 32px; } }
    </style>
</head>
<body>
<header>
    <div class="logo"><a href="index.php">فروشگاه <span>رادین</span></a></div>
    <nav>
        <ul>
            <li><a href="index.php">خانه</a></li>
            <li><a href="products.php">محصولات</a></li>
            <?php if(isset($_SESSION['user_logged_in'])): ?>
                <li><a href="user_panel.php">پنل کاربری</a></li>
                <li><a href="auth/logout.php">خروج</a></li>
            <?php else: ?>
                <li><a href="auth/login.php">ورود</a></li>
                <li><a href="auth/register.php">ثبت نام</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="cart-icon"><a href="cart.php">🛒 سبد خرید</a></div>
</header>
<div class="hero">
    <h1>به فروشگاه رادین خوش آمدید</h1>
    <p>بهترین قیمت‌ها و با کیفیت‌ترین قطعات الکترونیکی</p>
    <a href="products.php" class="btn">مشاهده محصولات</a>
</div>
<div class="container">
    <h2 class="section-title">جدیدترین محصولات</h2>
    <div class="products-grid">
        <?php while($product = mysqli_fetch_assoc($products)): ?>
            <div class="product-card">
                <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <h3><?php echo $product['name']; ?></h3>
                <div class="price"><?php echo number_format($product['price']); ?> تومان</div>
                <a href="product_detail.php?id=<?php echo $product['id_p']; ?>" class="btn-buy">مشاهده و خرید</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<footer>
    <div class="footer-links">
        <a href="about.php">درباره ما</a>
        <a href="rules.php">قوانین و مقررات</a>
        <a href="contact.php">ارتباط با ما</a>
    </div>
    <p>تمامی حقوق محفوظ است - فروشگاه پارت</p>
</footer>
</body>
</html>