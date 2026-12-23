<?php
//hủy phiên đăng nhập
session_start();
session_destroy();
header("Location: 15_index.php");
exit();
?>