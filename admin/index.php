<?php
include "auth_check.php";
include "../auth/config.php";

$products_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$users_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$orders_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id_p DESC");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پنل مدیریت</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        .header { background: #333; color: white; padding: 15px; text-align: center; }
        .menu { background: #444; padding: 10px; text-align: center; }
        .menu a { color: white; text-decoration: none; margin: 0 15px; padding: 5px 10px; }
        .menu a:hover { background: #555; border-radius: 5px; }
        .stats { display: flex; gap: 20px; padding: 30px; justify-content: center; flex-wrap: wrap; }
        .stat-card { background: white; padding: 30px; border-radius: 10px; text-align: center; width: 200px; box-shadow: 0 0 10px #ccc; }
        .stat-card .number { font-size: 36px; font-weight: bold; color: #667eea; }
        .products-table { background: white; margin: 20px; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background: #333; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 5px; }
        .btn-edit { background: #ffc107; color: #333; }
        .btn-delete { background: #dc3545; color: white; }
        footer { text-align: center; padding: 20px; background: #333; color: white; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>پنل مدیریت</h1>
        <p>خوش آمدید <?php echo $_SESSION['admin_username']; ?> | <a href="logout.php" style="color:red">خروج</a></p>
    </div>
    <div class="menu">
        <a href="index.php">🏠 داشبورد</a>
        <a href="add_product.php">➕ افزودن محصول</a>
        <a href="users.php">👥 کاربران</a>
        <a href="orders.php">📦 سفارشات</a>
    </div>
    <div class="stats">
        <div class="stat-card"><div class="number"><?php echo $products_count; ?></div><div>محصولات</div></div>
        <div class="stat-card"><div class="number"><?php echo $users_count; ?></div><div>کاربران</div></div>
        <div class="stat-card"><div class="number"><?php echo $orders_count; ?></div><div>سفارشات</div></div>
    </div>
    <div class="products-table">
        <h3>لیست محصولات</h3>
         <table>
            <tr><th>شناسه</th><th>نام</th><th>قیمت</th><th>موجودی</th><th>عملیات</th></tr>
            <?php while($p = mysqli_fetch_assoc($products)): ?>
            <tr>
                <td><?php echo $p['id_p']; ?></td>
                <td><?php echo $p['name']; ?></td>
                <td><?php echo number_format($p['price']); ?> تومان</td>
                <td><?php echo $p['quantity']; ?></td>
                <td>
                    <a href="edit_product.php?id=<?php echo $p['id_p']; ?>" class="btn btn-edit">✏️</a>
                    <a href="delete_product.php?id=<?php echo $p['id_p']; ?>" class="btn btn-delete" onclick="return confirm('حذف شود؟')">🗑️</a>
                </td>
            </tr>
            <?php endwhile; ?>
         </table>
    </div>
    <footer>فروشگاه پارت - پنل مدیریت</footer>
</body>
</html>