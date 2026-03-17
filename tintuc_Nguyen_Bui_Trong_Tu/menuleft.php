<?php
    include_once "myfunct.php";
    $theloais = getTheLoais();
?>

<div class="col-md-3">
    <ul class="list-group" id="menu">
        <li href="#" class="list-group-item menu1 active">
            Danh sách thể loại
        </li>

        <?php while($rowTL = mysqli_fetch_assoc($theloais)) {
            $idTL = $rowTL['id'];
            $loaiTIns = getLoaiTinByIdTheLoai($idTL);
            if(mysqli_num_rows($loaiTIns) > 0) {
        ?>
        <li href="#" class="list-group-item menu1">
            <?php echo $rowTL['Ten']; ?>
        </li>
        <ul>
            <?php while($rowLT = mysqli_fetch_assoc($loaiTIns)) { ?>
            <li class="list-group-item">
                <a href="loaitin.php?idLT=<?php echo $rowLT['id']; ?>"><?php echo $rowLT['Ten']; ?></a>
            </li>
            <?php } ?>
        </ul>
        <?php } ?>
        <?php } ?>
    </ul>
</div>
