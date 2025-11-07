<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/home.css">
<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/product.css">
<div class="simulated-space-small">
</div>
<?php
$pId = $_GET['id'];
function findProductByUrl($products, $url)
{
    foreach ($products as $category => $categoryProducts) {
        foreach ($categoryProducts as $product) {
            if ($product['url'] === $url) {
                return [$product, $category];
            }
        }
    }
    return null;
}
$res = findProductByUrl($products, $pId);

function findCategoryByClasstext($classtext, $categories)
{
    foreach ($categories as $category) {

        if ($category['classText'] === $classtext) {
            return $category['label'];
        }
    }
}


if ($res) {
    $product = $res[0];
    $category = findCategoryByClasstext($res[1], $categories);
?>
    <div class="content">
        <div class="prodid-title"><?php echo $category; ?></div>
        <div class="algo"></div>
        <div class="prodid-subtitle"></div>
        <div class="prodid-subtitle2"><?php echo $product['title']; ?><!-- <?php echo $product['subtitle']; ?> -->
        </div>
        <div class="prodid-img-container">
            <img class="prodid-img" src="<?php echo $rootUrl; ?>/public/img/productos/<?php echo $product['image']; ?>" />
        </div>
        <div class="prodid-cta-container">
            <a class="no-decoration" href="<?php echo $rootUrl; ?>/cotizar">
                <div class="prodid-cta-group">
                    <div class="prodid-cta-label">
                        <?php echo $ls['marketing_help']; ?>
                    </div>
                </div>
            </a>
        </div>
        <section class="prodid-data-section-container">
            <div class="prodid-info-container">
                <div class="prodid-data">
                    <div class="prodid-data-title">
                        <?php echo $ls['description']; ?>
                    </div>
                    <div class="prodid-data-text-container">
                        <div class="prodid-data-text"><?php echo $product['description']; ?></div>
                    </div>
                </div>
            </div>
            <div class="prodid-right">
                <div class="prodid-info-container">
                    <div class="prodid-data">
                        <div class="prodid-data-title">
                            <?php echo $ls['uses']; ?>
                        </div>
                        <div class="prodid-data-text-container">
                            <div class="prodid-data-text"><?php echo $product['uses']; ?></div>
                        </div>
                    </div>
                </div>

                <div class="prodid-info-container">
                    <div class="prodid-data">
                        <div class="prodid-data-title">
                            <?php echo $ls['presentation']; ?>
                        </div>
                        <div class="prodid-data-text-container">
                            <div class="prodid-data-text"><?php echo $product['presentation']; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
<?php
}
