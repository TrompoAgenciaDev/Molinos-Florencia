<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/home.css">
<div class="hero-main-container">
    <?php
    include './components/hero.php';
    ?>

</div>
<div class="content">
    <?php
    for ($i = 0; $i < 5; $i++) {
        $sm = $elMolinoContent[$i];
        include './components/molinoCard.php';
        if ($i == 1) {
    ?>
</div>
<img class="mol-image-big" src="<?php echo $rootUrl; ?>/public/img/molino/image-horizontal.jpg" />
<div class="content">
<?php
        }
    }
?>
</div>