<?php
    //mở phiên đăng nhập và mở cổng kết nối CSDL
    session_start();
    require_once '15_ketnoi.php';

    //nếu chưa có phiên đăng nhập (chỉnh thêm chỉ có chủ gian hàng mới cho dô) thì cho chuyển về trang giao diện đăng nhập
    if(!isset($_SESSION['user']) || $_SESSION['role'] !== "Chủ gian hàng") {
        header("Location: 15_login.php");
        exit(); //không chạy code phía dưới, khỏi cần phải viết nhánh else
    }

    //viết truy vấn chạy luôn
    $sql = "SELECT s.idSanPham, s.hinhSanPham, s.tenSanPham, l.tenLoai, s.gia, s.soLuong, k.size FROM sanpham s
            INNER JOIN loaisanpham l ON s.maLoai = l.maLoai
            INNER JOIN kichthuoc k on s.idSize = k.idSize;";
    $res = mysqli_query($conn, $sql);
?>

    <!DOCTYPE html>
    <html lang="en">    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <style>
      

        .nav {
            display: flex;
            flex-direction: row;
            gap: 30px;
            background-color: darkgray;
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

        .header, .footer {
            background-color: cadetblue;
            color: white;
            font-size: 50px;
            display: flex;
            justify-content: center;
        }
    </style>
    <body>
        <div class="header">Họ tên SV: Lâm Tấn Hưng                 mssv: 110123015                 mã đề: 15</div>
        <div class="nav">
        <!--này hiện tên đăng nhập dí quyền đang lưu trong mảng kết hợp SESSION-->
        <p>tên đăng nhập: <?=$_SESSION['user']?></p>
        <p>quyền của user này: <?=$_SESSION['role']?></p>
        <!--này là nút đăng xuất nè-->
        <a href="15_logout.php" class="btn">đăng xuất</a>
        </div>
        <div class="tool">
        
        </div>
        <div class="main">
            <table border=1>
            <thead>
                <tr>
                    <td>hình ảnh</td>
                    <td>tên sản phẩm</td>
                    <td>tên loại sản phẩm</td>
                    <td>giá</td>
                    <td>số lượng còn</td>
                    <td>size</td>

                    <!--phiên đăng nhập có quyền là admin (trong đề quyền đang là chủ của hàng) thì có thêm phần thao tác bổ sung nha-->
                    <?php if($_SESSION['role'] === "Quản trị viên" || $_SESSION['role'] === "Chủ gian hàng") : ?> <td>thao tác</td> <?php endif ?>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)) : ?>
                    <tr>
                        <td><img src="<?= $row['hinhSanPham']?>" alt="" width="80"></td>
                        <td><?= $row['tenSanPham']?></td>
                        <td><?= $row['tenLoai']?></td>
                        <td><?= $row['gia']?></td>
                        <td><?= $row['soLuong']?></td>
                        <td><?= $row['size']?></td>
                        
                        
                <!--đi kèm theo với cột thao tác sẽ có thêm nút sửa và xóa (nhớ là với quyền admin và theo để là chủ gian hàng nha)-->
                        <?php if($_SESSION['role'] === "Quản trị viên" || $_SESSION['role'] === "Chủ gian hàng") : ?> 
                            <td>
                                <!--chỗ ?id= là để lấy cái mã, dựa vào mã để sửa theo nguồn-->
                                <a href="15_sua.php?id=<?= $row['idSanPham']?>" class="btn">Sửa</a>
                            </td> 
                        <?php endif ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            </table>
        </div>
        <div class="footer">Họ tên SV: Lâm Tấn Hưng                 mssv: 110123015                 mã đề: 15</div>

    </body>
    </html>







