
<style>
/* Style chung cho các phần tử */
.row {
    display: flex;
    flex-wrap: wrap;
    margin: 10px 0;
}

.mb {
    margin-bottom: 20px;
}

.boxtrai {
    width: 100%;
    background-color: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.mr {
    margin-right: 15px;
}

/* Tiêu đề của các box */
.boxtitle {
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
    text-align: center;
    text-transform: uppercase;
}

/* Nội dung chính của các box */
.boxcontent {
    font-size: 1rem;
    color: #555;
    text-align: left;
}

/* Style cho bảng đơn hàng */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
    font-size: 1rem;
}

th {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
}

td {
    background-color: #f9f9f9;
}

/* Style cho các dòng của bảng */
tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #ddd;
    cursor: pointer;
}

/* Style cho cột Tình trạng đơn hàng */
.ttdh {
    font-weight: bold;
    text-transform: capitalize;
}

.cart {
    margin-top: 15px;
}

.cart td, .cart th {
    font-size: 14px;
    text-align: center;
    padding: 12px;
}

.cart th {
    background-color: #4CAF50;
    color: #fff;
}

.cart tr:nth-child(even) {
    background-color: #f9f9f9;
}

.cart tr:hover {
    background-color: #f1f1f1;
}

</style>
<div class="row mb">
    <div class="boxtrai mr">



    <div class="row mb">

        <div class="boxtitle">ĐƠN HÀNG CỦA BẠN</div>
        <div class="row boxcontent cart">
            <table>
                <tr>
                    <th>MÃ ĐƠN HÀNG</th>
                    <th>NGÀY ĐẶT</th>
                    <th>SỐ LƯỢNG</th>
                    <th>TỔNG GIÁ TRỊ ĐƠN HÀNG</th>
                    <th>Tình trạng đơn hàng</th>
                </tr>
                <?php
                    if(is_array($listbill)){
                        foreach ($listbill as $bill) {
                            extract($bill);
                            $ttdh=get_ttdh($bill['bill_status']);
                            $countsp=loadall_cart_count($bill['id']);
                            echo '<tr>
                                <td>DAM-'.$bill['id'].'</td>
                                <td>'.$bill['ngaydathang'].'</td>
                                <td>'.$countsp.'</td>
                                <td>'.$bill['total'].'</td>
                                <td>'.$ttdh.'</td>
                                </tr>';
                        }
                    }
                ?>
                


            </table>
        </div>
    </div>

    </div>
</div>
