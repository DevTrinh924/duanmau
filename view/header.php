<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dự án mẫu</title>
    <link rel="stylesheet" href="css/trangchu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="boxcenter">
        <!-- đầu trang -->
        <div class="row  header">
            <img src="view/images/logo.png" alt="logo công ty">
            <h1>Siêu Thị Trực Tuyến</h1>
            <a href="index.php?act=mybill"><i class="fa-solid fa-bag-shopping" ></i><h3>Giỏ hàng</h3></a>
        </div>
        <!-- section -->
        <section class="sectionId mb">
            <ul>
                <li><i class="fa-solid fa-money-bill-wave"></i>  Ship cod trên toàn quốc</li>
                <li><i class="fa-solid fa-umbrella"></i>  Sản phẩm chính hãng</li>
                <li><i class="fa-solid fa-truck"></i>  Miễn phí giao hàng tận nơi</li>
            </ul>
        </section>

        <!-- phần navbar -->
        <div class="row mb menu">
            <ul>
                <form action="index.php?act=sanpham" method="post">
                    <input id="boxsearch" type="text" name="kyw">
                    <input id="boxsubmit" type="submit" name="timkiem" value="Tìm Kiếm">
                </form>
                <li><a href="index.php">TRANG CHỦ</a></li>
                <li><a href="index.php?act=gioithieu">GIỚI THIỆU</a></li>
                <li><a href="index.php?act=lienhe">LIÊN HỆ</a></li>
                <li><a href="index.php?act=gopy">GÓP Ý</a></li>
                <li><a href="index.php?act=hoidap">HỎI ĐÁP</a></li>
            </ul>
        </div>