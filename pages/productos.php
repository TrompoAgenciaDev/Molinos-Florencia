<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/home.css">
<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/products.css">
<div class="hero-main-container">
    <?php
    function getLabelByClassText($categories, $classText)
    {
        foreach ($categories as $category) {
            if ($category['classText'] === $classText) {
                return $category['label'];
            }
        }
        // Devolver algo por defecto o manejar el caso en que no se encuentra la coincidencia
        return null;
    }
    include './components/hero.php';
    ?>

</div>
<div class="filter-container">
    <?php
    include './components/catFilter.php';
    ?>
</div>

<div class="content">


    <div class="featured-container">
        <?php
        foreach ($products as $key => $line) {
        ?>
            <div class="featured-container-child animate__animated filter-item <?php echo $key; ?>">
                <div class="prod-cat-title-container">
                    <h1 class="prod-cat-title">
                        <?php echo getLabelByClassText($categories, $key); ?>
                    </h1>
                </div>

                <?php
                foreach ($line as $product) {
                    include './components/productCard.php';
                }
                ?>
            </div>
        <?php
        }
        ?>

    </div>
</div>