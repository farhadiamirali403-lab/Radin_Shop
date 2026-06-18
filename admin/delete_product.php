<?php
include "auth_check.php";
include "../auth/config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    mysqli_query($conn, "DELETE FROM products WHERE id_p = $id");
}
header("Location: index.php");
exit();
?>