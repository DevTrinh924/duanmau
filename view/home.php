<div class="row mb">
            <!-- box trái thân trang -->
            <div class="boxtrai mr">
                <div class="row">
                    <div class="banner">
                        <!-- Slideshow container -->
                        <div class="slideshow-container">

                            <!-- Full-width images with number and caption text -->
                            <div class="mySlides fade">
                                <div class="numbertext">1 / 3</div>
                                <img src="view/images/banner11.jpg" style="width:100%">
                                <div class="text">Sản phẩm được khách hàng tin dùng</div>
                            </div>

                            <div class="mySlides fade">
                                <div class="numbertext">2 / 3</div>
                                <img src="view/images/banner22.jpg" style="width:100%">
                                <div class="text">Cảm ơn sự lựa chọn của khách hàng</div>
                            </div>

                            <div class="mySlides fade">
                                <div class="numbertext">3 / 3</div>
                                <img src="view/images/banner33.jpg" style="width:100%">
                                <div class="text">Sự hài lòng của khách hàng là niềm vui của chúng tôi!</div>
                            </div>

                            <!-- Next and previous buttons -->
                            
                            </div>
                            <br>

                            <!-- The dots/circles -->
                            <div style="text-align:center">
                            <span class="dot" onclick="currentSlide(1)"></span>
                            <span class="dot" onclick="currentSlide(2)"></span>
                            <span class="dot" onclick="currentSlide(3)"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                        $i=0;
                        foreach ($spnew as $sp) {
                            extract($sp);
                            $linksp="index.php?act=sanphamct&idsp=".$id;
                            $hinh=$img_path.$img;
                            if(($i==2)||($i==5)||($i==8)||($i==11)||($i==14)){
                                $mr="";
                            }else{
                                $mr="mr";
                            }
                            echo '<div  class="boxsp '.$mr.'">
                                    <div id="hinhsp" class="row img"><a href="'.$linksp.'"><img src="'.$hinh.'" alt=""></a></div>
                                    <p>Giá: '.$price.' VNĐ</p>
                                <a href="'.$linksp.'">'.$name.'</a>
                                <div class="row btnaddtocart">
                                    <form action="index.php?act=addtocart" method="post">
                                        <input type="hidden" name="id" value="'.$id.'">
                                        <input type="hidden" name="name" value="'.$name.'">
                                        <input type="hidden" name="img" value="'.$img.'">
                                        <input type="hidden" name="price" value="'.$price.'">
                                        <input type="submit" name="addtocart" value="Thêm vào giỏ hàng">
                                    </form>
                                </div>
                                </div>';
                            $i+=1;
                        }
                    ?>
                    <!-- <div class="boxsp mr">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    <div class="boxsp mr">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    <div class="boxsp">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    
                    <div class="boxsp mr">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    <div class="boxsp mr">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    <div class="boxsp">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    
                    <div class="boxsp mr">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    <div class="boxsp mr">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div>
                    <div class="boxsp">
                        <div class="img"><img src="view/images/imghh/mayhuyethocbc30s.png" alt=""></div>
                        <p>1.000.000 vnđ</p>
                        <a href="#">Máy huyết học bc30s</a>
                    </div> -->
                </div>
            </div>
            <!-- box phải thân trang -->
            <div class="boxphai">
                <?php include "boxright.php";?>
            </div>
        </div>