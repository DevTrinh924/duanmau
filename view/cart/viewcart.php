<div class="row mb">
            <!-- box trái thân trang -->
            <div class="boxtrai mr">
            <div class="row mb">
                
            <div class="boxtitle">GIỎ HÀNG</div>
                <div class="row boxcontent cart">
                    <table>
                        
                        <?php
                            viewcart(1);
                        ?>
                        <!-- <tr>
                            <td>1</td>
                            <td><img src="view/images/imgsinhhoa/bantudong88a.jpg" alt="" height="80px"></td>
                            <td>Máy sinh hoá tự động BA88A</td>
                            <td>100</td>
                            <td>2</td>
                            <td>200 vnd</td>
                            <td><input type="button" value="Xoá"></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td><img src="view/images/imghh/huyethocbc20s.jpg" alt="" height="80px"></td>
                            <td>Máy phân tích huyết học bc20s</td>
                            <td>100</td>
                            <td>3</td>
                            <td>300 vnd</td>
                            <td><input type="button" value="Xoá"></td>
                        </tr> -->
                    </table>
                </div>
            </div>

            <div class="row mb bill">
            <a href="index.php?act=bill"><input type="button" value="Đồng ý đặt hàng"></a><a href="index.php?act=delcart"><input type="button" value="Xoá giỏ hàng"></a>
            </div>
            
            </div>
            <!-- box phải thân trang -->
            <div class="boxphai">
                <?php include "view/boxright.php";?>
            </div>
        </div>