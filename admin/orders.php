<?php
include "auth_check.php";
include "../auth/config.php";

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
}

$orders = mysqli_query($conn, "SELECT orders.*, users.username, products.name as product_name 
                               FROM orders JOIN users ON orders.user_id = users.id 
                               JOIN products ON orders.product_id = products.id_p 
                               ORDER BY orders.order_date DESC");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سفارشات</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        .header { background: #333; color: white; padding: 15px; text-align: center; }
        .menu { background: #444; padding: 10px; text-align: center; }
        .menu a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 1200px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background: #333; color: white; }
        select { padding: 5px; border-radius: 5px; }
        button { background: #28a745; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .pending { background: #ffc107; padding: 3px 8px; border-radius: 5px; }
        .completed { background: #28a745; color: white; padding: 3px 8px; border-radius: 5px; }
        .cancelled { background: #dc3545; color: white; padding: 3px 8px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header"><h1>پنل مدیریت</h1><p><?php echo $_SESSION['admin_username']; ?> | <a href="logout.php" style="color:red">خروج</a></p></div>
    <div class="menu"><a href="index.php">داشبورد</a><a href="add_product.php">افزودن محصول</a><a href="users.php">کاربران</a><a href="orders.php">سفارشات</a></div>
    <div class="container">
        <h2>📦 سفارشات</h2>
        <table>
            <thead><tr><th>شناسه</th><th>کاربر</th><th>محصول</th><th>تعداد</th><th>تاریخ</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
            <?php while($o = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td><?php echo $o['id']; ?></td>
                <td><?php echo $o['username']; ?></td>
                <td><?php echo $o['product_name']; ?></td>
                <td><?php echo $o['quantity']; ?></td>
                <td><?php echo $o['order_date']; ?></td>
                <td><span class="<?php echo $o['status']; ?>"><?php echo $o['status']=='pending'?'در انتظار':($o['status']=='completed'?'تکمیل':'لغو'); ?></span></td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                        <select name="status">
                            <option value="pending" <?php echo $o['status']=='pending'?'selected':''; ?>>در انتظار</option>
                            <option value="completed" <?php echo $o['status']=='completed'?'selected':''; ?>>تکمیل</option>
                            <option value="cancelled" <?php echo $o['status']=='cancelled'?'selected':''; ?>>لغو</option>
                        </select>
                        <button type="submit" name="update_status">تغییر</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>