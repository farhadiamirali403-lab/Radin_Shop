<?php
session_start();
include "auth/config.php";

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$query = "SELECT * FROM products";
if ($search) {
    $query .= " WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
}
$products = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>محصولات</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        header { background: #333; color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo a { color: white; text-decoration: none; font-size: 24px; }
        .logo span { color: #ff6b6b; }
        nav ul { display: flex; list-style: none; }
        nav ul li a { color: white; text-decoration: none; padding: 0 15px; }
        .cart-icon a { color: white; background: #ff6b6b; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .search-box { margin-bottom: 30px; text-align: center; }
        .search-box input { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 5px; }
        .search-box button { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
        .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s; }
        .product-card:hover { transform: translateY(-5px); }
        .product-card img { width: 100%; height: 200px; object-fit: cover; }
        .product-card h3 { padding: 15px; font-size: 18px; }
        .product-card .price { padding: 0 15px; color: #ff6b6b; font-size: 20px; font-weight: bold; }
        .product-card .btn-buy { display: block; margin: 15px; padding: 10px; background: #667eea; color: white; text-decoration: none; text-align: center; border-radius: 5px; }
        footer { background: #333; color: white; text-align: center; padding: 30px; margin-top: 50px; }
    </style>
</head>
<body>
<header>
    <div class="logo"><a href="index.php">فروشگاه <span>پارت</span></a></div>
    <nav><ul><li><a href="index.php">خانه</a></li><li><a href="products.php">محصولات</a></li><?php if(isset($_SESSION['user_logged_in'])): ?><li><a href="auth/logout.php">خروج</a></li><?php else: ?><li><a href="auth/login.php">ورود</a></li><?php endif; ?></ul></nav>
    <div class="cart-icon"><a href="cart.php">🛒 سبد خرید</a></div>
</header>
<div class="container">
    <div class="search-box"><form method="get"><input type="text" name="search" placeholder="جستجو..." value="<?php echo $search; ?>"><button type="submit">جستجو</button></form></div>
    <div class="products-grid"><?php while($p = mysqli_fetch_assoc($products)): ?><div class="product-card"><img src="uploads/<?php echo $p['image']; ?>"><h3><?php echo $p['name']; ?></h3><div class="price"><?php echo number_format($p['price']); ?> تومان</div><a href="product_detail.php?id=<?php echo $p['id_p']; ?>" class="btn-buy">مشاهده</a></div><?php endwhile; ?></div>
</div>
<footer><p>فروشگاه پارت</p></footer>
</body>
</html>