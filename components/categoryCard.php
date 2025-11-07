<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/categoryCard.css" />
<a class="category-card-a" href="<?php echo $rootUrl; ?>/categoria/<?php echo $cat['url']; ?>">
    <div class="category-card-container">
        <img class="category-card-img" src="<?php echo $rootUrl; ?>/public/img/categorias/<?php echo $cat['classText']; ?>.jpg" />
        <div class="category-card-separator-container">
            <div class="category-card-separator"></div>
        </div>
        <div class="category-card-title"><?php echo $cat['label']; ?></div>
        <div class="category-card-subtitle">
            <?php echo $ls['view_more']; ?>
        </div>
    </div>
</a>