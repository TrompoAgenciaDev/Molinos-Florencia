<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/home.css">
<div class="simulated-space-small">
</div>
<div class="content">
    <h2 class="cat-title">Categorías</h2>
    <div class="featured-container">
        <?php
        foreach ($categories as $cat) {
            include './components/categoryCard.php';
        }
        ?>
    </div>

</div>