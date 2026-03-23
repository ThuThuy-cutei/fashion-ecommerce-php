
            <h3>Xem đơn hàng </h3>
<?php
	$code = $_GET['code'];
	$sql_lietke_dh = "SELECT * FROM tbl_cart_details,tbl_sanpham WHERE tbl_cart_details.id_sanpham=tbl_sanpham.id_sanpham AND tbl_cart_details.code_cart='".$code."' ORDER BY tbl_cart_details.id_cart_details DESC";
	//lấy dữ liệu từ bảng sản phẩm và cart details điều kiện 2 id bằng nahu và code trên get phải bằng code trong tbl cart details
  $query_lietke_dh = mysqli_query($mysqli,$sql_lietke_dh);
?>
	<table class="table table-bordered table-hover" style="margin-top: 20px;">
    <thead>
  <tr >
  	<th>Id</th>
    <th>Mã đơn hàng</th>
    <th>Tên sản phẩm</th>
    <th>Ảnh</th>

    <th>Số lượng</th>
    <th>Đơn giá</th>

  
  
  </tr>
  <?php
  $i = 0;
  $tongtien = 0;
  $tienlai = 0;
  $giaspkm=0;
  while($row = mysqli_fetch_array($query_lietke_dh)){
    if ($row['km']>0){
      $giaspkm=$row['giasp']-($row['giasp']*($row['km']/100));
    }else {
      $giaspkm=$row['giasp'];
    }
  	$i++;
  	$thanhtien = $giaspkm*$row['soluongmua'];
  	$tongtien += $thanhtien ;
    $tienlaia = $row['giagockm'] * $row['soluongmua'];
    $tienlai+= $tienlaia;
    $lai= $tongtien - $tienlai;
    $lais=$thanhtien - $tienlaia ;
?>
  <tr>
  	<th><?php echo $i ?></th>
    <th><?php echo $row['code_cart'] ?></th>
    <th><?php echo $row['tensanpham'] ?></th>
    <th><img style="width:50px;max-height:80px;" src = "admincp/modules/quanlysp/uploads/<?php echo $row['hinhanh'];  ?>"></th>

    <th><?php echo $row['soluongmua'] ?></th>

    <th><?php echo number_format($giaspkm).'đ' ?></th>

   	
  </tr>
  <?php
  } 
  ?>
  <tr>
  	<th colspan="6">
   		<p>Tổng tiền : <?php echo number_format($tongtien,0,',','.').'vnđ' ?></p>
   	</th>

   
  </tr>

</thead>
 
</table>
</div>