<?php
include "auth_check.php";
include "../auth/config.php";

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت کاربران</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        .header { background: #333; color: white; padding: 15px; text-align: center; }
        .menu { background: #444; padding: 10px; text-align: center; }
        .menu a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 1000px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background: #333; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 5px; }
        .btn-edit { background: #ffc107; color: #333; }
        .btn-delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="header"><h1>پنل مدیریت</h1><p><?php echo $_SESSION['admin_username']; ?> | <a href="logout.php" style="color:red">خروج</a></p></div>
    <div class="menu"><a href="index.php">داشبورد</a><a href="add_product.php">افزودن محصول</a><a href="users.php">کاربران</a><a href="orders.php">سفارشات</a></div>
    <div class="container">
        <h2>👥 کاربران</h2>
        <table>
            <tr><th>شناسه</th><th>نام کاربری</th><th>ایمیل</th><th>تاریخ عضویت</th><th>عملیات</th></tr>
            <?php while($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo $u['username']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td><?php echo $u['created_at']; ?></td>
                <td><a href="edit_user.php?id=<?php echo $u['id']; ?>" class="btn btn-edit">ویرایش</a> <a href="delete_user.php?id=<?php echo $u['id']; ?>" class="btn btn-delete" onclick="return confirm('حذف شود؟')">حذف</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>