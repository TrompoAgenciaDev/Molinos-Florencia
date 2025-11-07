<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/hero.css" />
<script>
    addEventListener('DOMContentLoaded', function() {
        const heroVideo = document.getElementById('hero-video');
        if (heroVideo) {
            heroVideo.play();
        }
    });
</script>
<div class="video-container">
    <video autoplay muted loop id="video-hero" preload="yes" src="<?php echo $rootUrl; ?>/public/img/video1.mov">
        <!-- <source src="<?php echo $rootUrl; ?>/public/img/video-hero.mp4" type="video/mp4"> -->
        <!-- Fuente para resoluciones más bajas -->
        <source src="<?php echo $rootUrl; ?>/public/img/video-hero-S.mp4" type="video/mp4" media="screen and (max-width: 800px)">

        <!-- Fuente para resoluciones medias -->
        <source src="<?php echo $rootUrl; ?>/public/img/video-hero-M.mp4" type="video/mp4" media="screen and (min-width: 1280px) and (max-width: 1200px)">

        <!-- Fuente para resoluciones más altas -->
        <source src="<?php echo $rootUrl; ?>/public/img/video-hero-L.mp4" type="video/mp4" media="screen and (min-width: 1640px)">
        <img class="dji-0010-1-icon" alt="" src="<?php echo $rootUrl; ?>/public/<?php echo $pages[$page]['image']; ?>" />
    </video>
    <!--     <div class="header">
        <h1>Your Header</h1>
    </div> -->
    <div class="content-hero">
        <h2><?php echo $pages[$page]['title']; ?></h2>
        <h3> <?php echo $pages[$page]['subtitle']; ?></h3>
        <?php if ($page == 'home') { ?>
            <a href="<?php echo $rootUrl; ?>/productos" class=" no-decoration">
                <div class="button2">
                    <div pages="ver-todos-los">
                        <?php echo $ls['products']; ?>
                    </div>
                </div>
            </a>
        <?php } else { ?>
            <div class="hero-spacer">
            <?php } ?>
            <p>
            <div class="mouse-down"></div>
            </p>
            </div>
    </div>