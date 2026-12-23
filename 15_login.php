<?php

//mở khóa session
session_start();
require_once '15_ketnoi.php';

//biến error chưa lỗi 
$errorMessage = "";

//xử lý khi người dùng bấm login mới chạy
if(isset($_POST['btn-login'])) {

    //lấy tên đăng nhập và mật khẩu
    $username =  $_POST['username'];
    $password = $_POST['password'];

    //tạo biễn chứa chuỗi câu lệnh sql và kiểm tra xem có dinfg nào khớp với tên đăng nhập và mật khẩu không
    $sql = "SELECT * FROM nguoidung n 
            INNER JOIN phanquyen q ON n.maPhanQuyen = q.maPhanQuyen 
            WHERE n.tenDangNhap ='".$username."' AND n.matKhau = '".md5($password)."';";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0) {

        //nếu lấy được, chuyển dữ liệu đó thành màng kết hợp
        $row = mysqli_fetch_assoc($res);

        //lúc này cso mảng chưa thông tin người dùng là tên đăng nhập và mật khẩu, bắt đầu đăng ký phiên đăng nhập
        $_SESSION['user'] = $row['tenDangNhap'];
        $_SESSION['role'] = $row['tenPhanQuyen'];

        //điều hướng về trang chủ index nếu đăng nhập thành công dù ở bất cứ quyền gì, giao diện hiển thị theo quyền tương ứng
        header("Location: 15_index.php");
        exit(); //ngừng chạy các code ở bên dưới
    }
    else {
        $errorMessage = "sai tên đăng nhập hoặc mật khẩu!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .header, .footer {
            background-color: cadetblue;
            color: white;
            font-size: 50px;
            display: flex;
            justify-content: center;
        }
        .btn {
            border: 1px solid;
            border-radius: 10px;;
            text-decoration: none;
            background-color: cornflowerblue;
            color: white;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            padding: 10px 10px;
        }
</style>
<body>
    <div class="header">Họ tên SV: Lâm Tấn Hưng                 mssv: 110123015                 mã đề: 15</div>

    <form action="" method="post" name="login-form">
    <p>nhập tên đăng nhập:</p>
    <input type="text" name="username" id="username">

    <p>nhập mật khẩu: </p>
    <input type="password" name="password" id="password">

    <br>
    
    <!--lưu ý chỗ name của nút submit để có thể thực hiện phần code trên-->
    <button type="submit" name="btn-login" class="btn">đăng nhập nè</button>
    <br>

    <!--chỗ này là chỗ để error nhe-->

    <?php if($errorMessage != "") : ?> <?=$errorMessage?> <?php endif;?>

            <div class="footer">Họ tên SV: Lâm Tấn Hưng                 mssv: 110123015                 mã đề: 15</div>

</form>
</body>
</html>