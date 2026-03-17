<?php
	include_once "myfunct.php";
	$idLT = $_GET['idLT'];
	$p = isset($_GET['p']) ? $_GET['p'] : 1;
	$tins = getTinByLoaiTin($idLT);
	$stt = 5;
	$sttT = mysqli_num_rows($tins);
	$sttPage = ceil($sttT / $stt);
	$from = ($p-1)*$stt;
	$tinPaging = getTinByLoaiTinPaging($idLT,$from,$stt);
	$offset = 2;
	$batDau = max(1,$p-$offset);
	$ketThuc = min($sttPage,$p+$offset);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title> Nguyễn Bùi Trọng Tú</title>

    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/shop-homepage.css" rel="stylesheet">
    <link href="css/my.css" rel="stylesheet">



</head>

<body>

    <!-- Navigation -->
	<?php include "nav.php"; ?>

    <!-- Page Content -->
    <div class="container">
        <div class="row">

            <?php include "menuleft.php"; ?>

            <div class="col-md-9 ">
                <div class="panel panel-default">
                    <div class="panel-heading" style="background-color:#337AB7; color:white;">
						<?php $loaiTin = mysqli_fetch_assoc(getTheLoaiByIdLoaiTin($idLT)); ?>
                        <h4><b><?php echo $loaiTin['Ten']; ?></b></h4>
                    </div>

					<?php while($rowTin = mysqli_fetch_assoc($tinPaging)) { ?>
                    <div class="row-item row">
                        <div class="col-md-3">

                            <a href="chitiet.php?idTin=<?php echo $rowTin['id']; ?>">
                                <br>
                                <img width="200px" height="200px" class="img-responsive" src="img/tintuc/<?php echo $rowTin['Hinh']; ?>" alt="">
                            </a>
                        </div>

                        <div class="col-md-9">
                            <h3><?php echo $rowTin['TieuDe']; ?></h3>
                            <p><?php echo $rowTin['TomTat']; ?></p>
                            <a class="btn btn-primary" href="chitiet.php?idTin=<?php echo $rowTin['id']; ?>">Xem chi tiết <span class="glyphicon glyphicon-chevron-right"></span></a>
                        </div>
                        <div class="break"></div>
                    </div>
					<?php } ?>

                    <!-- Pagination -->
                    <div class="row text-center">
                        <div class="col-lg-12">
                            <ul class="pagination">
								<li>
									<a href="loaitin.php?idLT=<?php echo $idLT; ?>&p=1">&laquo;</a>
								</li>
								<?php for($i=$batDau; $i<=$ketThuc; $i++) {
									$active = $p == $i ? 'active' : '';
								?>
								<li class="<?php echo $active; ?>">
									<a href="loaitin.php?idLT=<?php echo $idLT; ?>&p=<?php echo $i; ?>"><?php echo $i; ?></a>
								</li>
								<?php } ?>
								<li>
									<a href="loaitin.php?idLT=<?php echo $idLT; ?>&p=<?php echo $sttPage; ?>">&raquo;</a>
								</li>
                            </ul>
                        </div>
                    </div>
                    <!-- /.row -->

                </div>
            </div> 

        </div>

    </div>
    <!-- end Page Content -->

    <!-- Footer -->
    <?php include "footer.php"; ?>
    <!-- end Footer -->

    <!-- jQuery -->
    <script src="js/jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
    <script src="js/my.js"></script>

</body>

</html>
