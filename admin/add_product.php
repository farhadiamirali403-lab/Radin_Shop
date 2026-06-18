<?php
include "auth_check.php";
include "../auth/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (int)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];
    
    $image_name = "default.jpg";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    }
    
    $query = "INSERT INTO products (name, price, quantity, description, status, image) 
              VALUES ('$name', $price, $quantity, '$description', '$status', '$image_name')";
    
    if (mysqli_query($conn, $query)) {
        $message = "✅ محصول اضافه شد!";
    } else {
        $message = "❌ خطا: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>افزودن محصول</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        .header { background: #333; color: white; padding: 15px; text-align: center; }
        .menu { background: #444; padding: 10px; text-align: center; }
        .menu a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; background: #d4edda; color: green; }
    </style>
</head>
<body>
    <div class="header"><h1>پنل مدیریت</h1><p><?php echo $_SESSION['admin_username']; ?> | <a href="logout.php" style="color:red">خروج</a></p></div>
    <div class="menu"><a href="index.php">داشبورد</a><a href="add_product.php">افزودن محصول</a><a href="users.php">کاربران</a><a href="orders.php">سفارشات</a></div>
    <div class="container">
        <h2>➕ افزودن محصول</h2>
        <?php if($message) echo "<div class='message'>$message</div>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="نام محصول" required>
            <input type="number" name="price" placeholder="قیمت" required>
            <input type="number" name="quantity" placeholder="تعداد" required>
            <textarea name="description" rows="4" placeholder="توضیحات"></textarea>
            <select name="status"><option value="available">موجود</option><option value="unavailable">ناموجود</option></select>
            <input type="file" name="image">
            <button type="submit">افزودن</button>
        </form>
    </div>
</body>
</html>