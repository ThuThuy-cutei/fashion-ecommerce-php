<?php
ob_start();
$sql_danhmuc = "SELECT * FROM `tbl_danhmuc` ORDER BY `tbl_danhmuc`.`thutu` ASC";
$query_danhmuc = mysqli_query($mysqli, $sql_danhmuc);
?>

<div class="sidebar">
    <a href="./index.php" class="header-slb"><img src="./assets/img/logo.png" alt="logo" height="auto" width="60%"></a>
    <ul>
        <li><a href="index.php?quanly=shopall"><i class="ti-hand-point-right"></i> Tất cả sp</a></li>
        <li>
            <a href="index.php?quanly=sale" class="my-custom-link">
                <i class="ti-hand-point-right"></i> Khuyến mãi
                <span class="badge badge-danger badge-pill text-uppercase">Sale</span>
            </a>
        </li>

        <?php
        while ($row_danhmuc = mysqli_fetch_array($query_danhmuc)) {
        ?>
            <li><a href="index.php?quanly=danhmuc&id=<?php echo $row_danhmuc['id_danhmuc'] ?>"><i class="ti-hand-point-right"></i><?php echo $row_danhmuc['tendanhmuc'] ?></a></li>
        <?php
        }
        ?>

        <div class="lienhe_tick">
            <li><a href="#"><i class="ti-hand-point-right"></i> Liên hệ</a></li>
            <ul class="lienhe">
                <li><a href="#"><i class="ti-hand-point-right"></i> Facebook</a></li>
                <li><a href="#"><i class="ti-hand-point-right"></i> Instagram</a></li>
                <li><a href="#"><i class="ti-hand-point-right"></i> Email</a></li>
                <li><a href="#"><i class="ti-hand-point-right"></i> Zalo</a></li>
            </ul>
        </div>
        <li><a href="index.php?quanly=donhang"><i class="bi bi-bag"></i> Đơn hàng</a></li>
    </ul>
</div>
