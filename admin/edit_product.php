<?php
include "auth_check.php";
include "../auth/config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id_p = $id"));
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (int)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];
    
    $query = "UPDATE products SET name='$name', price=$price, quantity=$quantity, description='$description', status='$status' WHERE id_p=$id";
    
    if (mysqli_query($conn, $query)) {
        $message = "✅ ویرایش شد!";
        $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id_p = $id"));
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ویرایش محصول</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: #f5f5f5; }
        .header { background: #333; color: white; padding: 15px; text-align: center; }
        .menu { background: #444; padding: 10px; text-align: center; }
        .menu a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #007bff; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer; }
        .message { padding: 10px; background: #d4edda; color: green; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header"><h1>پنل مدیریت</h1><p><?php echo $_SESSION['admin_username']; ?> | <a href="logout.php" style="color:red">خروج</a></p></div>
    <div class="menu"><a href="index.php">داشبورد</a><a href="add_product.php">افزودن محصول</a><a href="users.php">کاربران</a><a href="orders.php">سفارشات</a></div>
    <div class="container">
        <h2>✏️ ویرایش محصول</h2>
        <?php if($message) echo "<div class='message'>$message</div>"; ?>
        <?php if($product): ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $product['id_p']; ?>">
            <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
            <input type="number" name="price" value="<?php echo $product['price']; ?>" required>
            <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required>
            <textarea name="description" rows="4"><?php echo $product['description']; ?></textarea>
            <select name="status"><option value="available" <?php echo $product['status']=='available'?'selected':''; ?>>موجود</option><option value="unavailable" <?php echo $product['status']=='unavailable'?'selected':''; ?>>ناموجود</option></select>
            <button type="submit">ذخیره</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>