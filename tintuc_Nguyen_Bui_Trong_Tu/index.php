<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title> Trang chủ - Nguyễn Bùi Trọng Tú - C24</title>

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

    	<!-- slider -->
    	<?php include "slider.php"; ?>
        <!-- end slide -->

        <div class="space20"></div>


        <div class="row main-left">
            <?php include "menuleft.php"; ?>

            <div class="col-md-9">
	            <div class="panel panel-default">
	            	<div class="panel-heading" style="background-color:#337AB7; color:white;" >
	            		<h2 style="margin-top:0px; margin-bottom:0px;"> Tin Tức</h2>
	            	</div>

	            	<div class="panel-body">
										<?php
							include_once "myfunct.php";
							$theLoais = getTheLoais();
							while($rowTheLoai = mysqli_fetch_assoc($theLoais)) {
								$idTL = $rowTheLoai['id'];
								$loaiTins = getLoaiTinByIdTheLoai($idTL);
								if(mysqli_num_rows($loaiTins) > 0) {
						?>
							
						
	            		<!-- item -->
					    <div class="row-item row">
		            			<h3>
		            				<a href="#"><?php echo $rowTheLoai['Ten']; ?></a> |
		            				<?php while($rowLoaiTin = mysqli_fetch_assoc($loaiTins)) { ?>
		            				<small><a href="loaitin.php?idLT=<?php echo $rowLoaiTin['id']; ?>"><i><?php echo $rowLoaiTin['Ten']; ?></i></a>/</small>
		            				<?php } ?>
		            			</h3>
							<?php $rowTinNB = mysqli_fetch_assoc(getTinNoiBatByIdTheLoai($idTL)); ?>
		            			<div class="col-md-12 border-right">
		            				<div class="col-md-3">
			                        <a href="chitiet.php?idTin=<?php echo $rowTinNB['id']; ?>">
			                            <img class="img-responsive" src="img/tintuc/<?php echo $rowTinNB['Hinh']; ?>" alt="">
			                        </a>
		                    </div>

			                    <div class="col-md-9">
			                        <h3><?php echo $rowTinNB['TieuDe']; ?></h3>
			                        <p><?php echo $rowTinNB['TomTat']; ?></p>
			                        <a class="btn btn-primary" href="chitiet.php?idTin=<?php echo $rowTinNB['id']; ?>">Xem chi tiết <span class="glyphicon glyphicon-chevron-right"></span></a>
						</div>

		                	</div>

							<div class="break"></div>
		                </div>
		                <!-- end item -->
					<?php } ?>
				<?php } ?>

					</div>
	            </div>
        	</div>
        </div>
        <!-- /.row -->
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
