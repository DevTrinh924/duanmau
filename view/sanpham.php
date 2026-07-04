<div class="row mb">
            <!-- box trái thân trang -->
            <div class="boxtrai mr">
            <div class="row mb">
                
            <div class="boxtitle">SẢN PHẨM:  <strong><?=$tendm?></strong></div>
                <div class="row boxcontent ">
                    <?php
                       $i=0;
                       foreach ($dssp as $sp) {
                           extract($sp);
                           $linksp="index.php?act=sanphamct&idsp=".$id;
                           $hinh=$img_path.$img;
                           if(($i==2)||($i==5)||($i==8)||($i==11)){
                               $mr="";
                           }else{
                               $mr="mr";
                           }
                           echo '<div class="boxsp '.$mr.'">
                                   <div class="img"><img src="'.$hinh.'" alt=""></div>
                                   <p>'.$price.' VNĐ</p>
                               <a href="'.$linksp.'">'.$name.'</a>
                               </div>';
                           $i+=1;
                       }
                        
                    ?>
                </div>
            </div>
            
            </div>
            <!-- box phải thân trang -->
            <div class="boxphai">
                <?php include "boxright.php";?>
            </div>
        </div>