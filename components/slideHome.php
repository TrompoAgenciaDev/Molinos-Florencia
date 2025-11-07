<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/slideHome.css" />
<a class="slide-home-a" href="<?php echo $rootUrl; ?>/<?php echo $s['url']; ?>">
    <div class="featured-content-container" style="background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), url(<?php echo $rootUrl; ?>/public/img/<?php echo $s['image']; ?>) center/cover">
        <div class="fc-text-container">

            <div class="featured-content-title"><?php echo $s['title']; ?></div>
            <div class="featured-content-subtitle">
                <?php echo $s['subtitle']; ?>
            </div>
            <div class="featured-content-text">
                <?php echo $s['text']; ?>
            </div>
        </div>
    </div>
</a>