<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/home.css">
<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/products.css">
<div class="simulated-space-small">
</div>
<?php
$lineId = $_GET['id'];
$lineArray = array_filter($categories, function ($category) use ($lineId) {
    return $category['url'] === $lineId;
});
$line = array_values($lineArray)[0];

?>
<div class="content">
    <div class="featured-container">
        <div class="featured-container-child">
            <div class="prod-cat-title-container">
                <h1 class="prod-cat-title"><?php echo $line['label']; ?></h1>
            </div>

            <?php
            foreach ($products[$line['classText']] as $product) {
                include './components/productCard.php';
            }
            ?>
        </div>
    </div>
</div>