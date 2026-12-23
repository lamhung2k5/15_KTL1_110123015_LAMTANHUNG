<?php
session_start();
require_once "15_ketnoi.php";

// Chặn quyền: chỉ admin (đề bây giờ là Chủ gian hàng) mới được vào sửa
if (!isset($_SESSION['role']) ||  $_SESSION['role'] !== "Chủ gian hàng") {
    die("Bạn không có quyền truy cập được đâu nhe");
}

// [MỚI 1] Lấy id từ URL (sua.php?id=5) và lấy thông tin cũ của sản phẩm đó lên
$id = $_GET['id'];
$res_sp = mysqli_query($conn, "SELECT * FROM sanpham s WHERE s.idSanPham = $id");
$sp = mysqli_fetch_assoc($res_sp); // Mảng $sp chứa toàn bộ dữ liệu cũ

// Lấy danh sách danh mục để đổ vào thẻ <select> (giống hệt them.php)
$res_dm = mysqli_query($conn, "SELECT * FROM loaisanpham;");
$res_size = mysqli_query($conn, "SELECT * FROM kichthuoc;");

// Khi người dùng bấm nút Cập nhật (nhớ khớp name="btn_sua" bên dưới!)
if (isset($_POST['btn_sua'])) {
  
    $tenSanPham = $_POST['tenSanPham'];
    $gia = $_POST['gia'];
    $maLoai = $_POST['maLoai'];
    $idSize = $_POST['idSize'];
    $soLuong = $_POST['soLuong'];


    // [MỚI 2] Xử lý ảnh: mặc định giữ tên ảnh cũ, có chọn ảnh mới thì mới up đè
    $ten_anh = $sp['hinh_anh']; 
    if ($_FILES['hinh_anh']['name'] != "") {
        $ten_anh = $_FILES['hinh_anh']['name'];
        $duong_dan_tam = $_FILES['hinh_anh']['tmp_name'];
        move_uploaded_file($duong_dan_tam, "/" . $ten_anh);
    }

    // [MỚI 3] Đổi INSERT thành UPDATE (BẮT BUỘC có WHERE id = $id)
    $sql = "UPDATE sanpham 
            SET hinhSanPham = '$$ten_anh', tenSanPham = '$tenSanPham', maLoai= '$maLoai', idSize = '$idSize', soLuong = '$soLuong', gia = '$gia' 
            WHERE idSanPham = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: 15_index.php");
        exit();
    } else {
        echo "Lỗi sửa: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
</head>
<style>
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

    <h2>Sửa sản phẩm</h2>

    <form method="POST" enctype="multipart/form-data">
        Tên sản phẩm:<br>
        <!-- [MỚI 4] Thêm value="..." để hiện lại chữ cũ -->
        <input type="text" name="tenSanPham" value="<?= $sp['tenSanPham'] ?>" required><br><br>        

        Giá:<br>
        <input type="number" name="gia" value="<?= $sp['gia'] ?>" required><br><br>

        số lượng còn:<br>
        <input type="number" name="soLuong" value="<?= $sp['soLuong'] ?>" required><br><br>

        size:<br>
        <select name="idSize">
            <?php while ($dm = mysqli_fetch_assoc($res_size)) : ?>
                <!-- [MỚI 6] Khớp danh mục cũ thì tự thêm chữ selected -->
                <option value="<?= $dm['idSize'] ?>" <?= ($dm['idSize'] == $sp['idSize']) ? 'selected' : '' ?>>
                    <?= $dm['size'] ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>
        Hình ảnh hiện tại:<br>
        <img src="<?= $sp['hinhSanPham'] ?>" width="80"><br>
        Chọn ảnh mới (bỏ trống nếu giữ ảnh cũ):<br>
        <!-- [MỚI 5] BỎ chữ required ở input file -->
        <input type="file" name="hinh_anh"><br><br>

        loại hoa:<br>
        <select name="maLoai">
            <?php while ($dm = mysqli_fetch_assoc($res_dm)) : ?>
                <!-- [MỚI 6] Khớp danh mục cũ thì tự thêm chữ selected -->
                <option value="<?= $dm['maLoai'] ?>" <?= ($dm['maLoai'] == $sp['maLoai']) ? 'selected' : '' ?>>
                    <?= $dm['tenLoai'] ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <!-- Khớp tên với isset($_POST['btn_sua']) ở trên -->
        <button type="submit" name="btn_sua" class="btn">Cập nhật</button>
        <a href="15_index.php">Quay lại</a>
    </form>
    <div class="footer">Họ tên SV: Lâm Tấn Hưng                 mssv: 110123015                 mã đề: 15</div>

</body>
</html>