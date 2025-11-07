<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/home.css">
<div class="hero-main-container">
    <?php
    include './components/hero.php';
    ?>

</div>
<div class="content">
    <div class="featured-container">
        <?php
        foreach ($featuredProducts as $product) {
            include './components/productCard.php';
        }
        ?>
        <a class="no-decoration" href="<?php echo $rootUrl; ?>/productos" class="button-more-products">
            <div class="button-more-products">
                <div class="cta-home">
                    <?php echo $ls['see_all_products']; ?>
                </div>
            </div>
        </a>
    </div>


    <div class="featured-container">
        <?php
        foreach ($featuredCategories as $cat) {
            include './components/categoryCard.php';
        }
        ?>
        <a class="no-decoration" href="<?php echo $rootUrl; ?>/categorias" class="button-more-products">
            <div class="button-more-products">
                <div class="cta-home">
                    <?php echo $ls['see_all_categories']; ?>
                </div>
            </div>
        </a>
    </div>

</div>
<section></section><?php
                    foreach ($featuredContent as $s) {
                        include './components/slideHome.php';
                    }
                    ?>