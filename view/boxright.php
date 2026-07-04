<div class="row mb">
                    <div class="boxtitle">TÀI KHOẢN</div>
                    <div class="boxcontent formtaikhoan">
                        <?php
                            if(isset($_SESSION['user'])){
                                extract($_SESSION['user']);
                        ?>
                            <div class="row mb10">
                                Xin chào <br>
                                <?=$user?>
                            </div>
                            <div class="row mb10">
                                <li>
                                    <a href="index.php?act=quenmk">Quên mật khẩu</a>
                                </li>
                                
                                <li>
                                    <a href="index.php?act=edit_taikhoan">Cập nhật tài khoản</a>
                                </li>
                                <?php if($role==1){ ?>
                                <li>
                                    <a href="admin/index.php">Đăng nhập Admin</a>
                                </li>
                                <?php }?>
                                <li>
                                    <a href="index.php?act=thoat">Thoát</a>
                                </li>
                            </div>
                        <?php

                            }else{
                        ?>
                        <form action="index.php?act=dangnhap" method="post">
                            <div class="row mb10">
                                TÊN ĐĂNG NHẬP <br>
                                <input type="text" name="user">
                            </div>
                            <div class="row mb10">
                                MẬT KHẨU <br>
                                <input type="password" name="pass">
                            </div>
                            <div class="row mb10">
                                <input type="checkbox" name="" >
                                GHI NHỚ TÀI KHOẢN?
                            </div>
                            <div class="row mb10">  
                                <input type="submit" value="Đăng nhập" name="dangnhap">
                            </div>
                        </form>
                            <li>
                                <a href="#">QUÊN MẬT KHẨU</a>
                            </li>
                            <li>
                                <a href="index.php?act=dangky">ĐĂNG KÍ THÀNH VIÊN</a>
                            </li>
                            <?php }?>
                    </div>
                </div>
                <div class="row mb">
                    <div class="boxtitle">DANH MỤC</div>
                    <div class="boxcontent2 menudoc">
                        <ul>
                            <?php
                            foreach ($dsdm as $dm) {
                                extract($dm);
                                $linkdm="index.php?act=sanpham&iddm=".$id;
                                echo '<li><a href="'.$linkdm.'">'.$name.'</a></li>';
                            }
                            ?>
                            <!-- <li><a href="#">ĐỒNG HỒ</a></li>
                            <li><a href="#">LAP TOP</a></li>
                            <li><a href="#">ĐIỆN THOẠI</a></li>
                            <li><a href="#">TI VI</a></li>
                            <li><a href="#">TỦ LẠNH</a></li>
                            <li><a href="#">QUẠT GIẤY</a></li>
                            <li><a href="#">MÁY BƠM</a></li>
                            <li><a href="#">XE MÁY</a></li> -->
                        </ul>
                    </div>
                    <div class="boxfooter searbox">
                        <form action="index.php?act=sanpham" method="post">
                            <input type="text" name="kyw">
                            <input type="submit" name="timkiem" value="Tìm Kiếm">
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="boxtitle">TOP 10 YÊU THÍCH</div>
                    <div class="row boxcontent ">
                        <?php
                        foreach ($dstop10 as $sp) {
                            extract($sp);
                            $linksp="index.php?act=sanphamct&idsp=".$id;
                            $img=$img_path.$img;
                            echo '<div class="row mb10 top10">
                                    <img src="'.$img.'" alt="">
                                    <a href="'.$linksp.'">'.$name.'</a>
                                </div>';
                        }
                        ?>
                        <!-- <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div>
                        <div class="row mb10 top10">
                            <img src="view/images/imghh/mayhuyethoc.jpg" alt="">
                            <a href="#">MÁY XÉT NGHIỆM HUYẾT HỌC</a>
                        </div> -->
                    </div>
                </div>