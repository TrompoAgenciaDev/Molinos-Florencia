<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/productCard.css" />
<a class="product-card-a" href="<?php echo $rootUrl; ?>/producto/<?php echo $product['url']; ?>">
    <div class="product-card-container">
        <img class="product-card-img" src="<?php echo $rootUrl; ?>/public/img/productos/<?php echo $product['image']; ?>" />
        <div class="product-card-title"><?php echo $product['title']; ?></div>
        <div class="product-card-separator-container">
            <div class="product-card-separator"></div>
        </div>
        <div class="product-card-subtitle"><?php echo $product['subtitle']; ?></div>
    </div>
</a>