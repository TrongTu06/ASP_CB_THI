 <?php
    include_once "myfunct.php";
    $slides = getSlides();
?>

<div class="row carousel-holder">
    <div class="col-md-12">
        <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
                <li data-target="#carousel-example-generic" data-slide-to="1"></li>
                <li data-target="#carousel-example-generic" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <?php $i = 0; while($rowSlide = mysqli_fetch_assoc($slides)) {
                    $active = $i==0 ? 'active' : '';
                ?>
                <div class="item <?php echo $active; ?>">
                    <img class="slide-image" src="img/slide/<?php echo $rowSlide['Hinh']; ?>" alt="">
                </div>
                <?php $i++; } ?>
            </div>
            <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                <span class="glyphicon glyphicon-chevron-left"></span>
            </a>
            <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                <span class="glyphicon glyphicon-chevron-right"></span>
            </a>
        </div>
    </div>
</div>