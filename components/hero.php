<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/hero.css" />
<script>
    addEventListener('DOMContentLoaded', function() {
        const heroVideo = document.getElementById('hero-video');
        if (heroVideo) {
            heroVideo.play();
        }
    });
</script>
<script>
    // Función que ajusta el margen
    function adjustMargin() {
        // Obtener la altura del primer div
        var height = document.getElementById('header-container').offsetHeight;
        var heroContetnHeight = document.getElementById('hero-content').offsetHeight;
        var downHeight = document.getElementById('container-down').offsetHeight;
        var contentHeroContainerPaddingLeft = parseInt(getComputedStyle(document.getElementById('content-hero-container')).paddingLeft);
        //console.log(contentHeroContainerPaddingLeft);
        // Aplicar esa altura como margen superior del segundo div
        document.getElementById('hero-content').style.top = (height + 50) + 'px';
        //document.getElementById('hero-content').style.height = (document.documentElement.clientHeight) + 'px';
        //document.getElementById('video-content').style.height = (document.documentElement.clientHeight) + 'px';
        <?php
        if ($page == 'home') {
        ?>
            document.getElementById('hero-video').style.height = (heroContetnHeight + height + 50 + downHeight + 50) + 'px';
        <?php
        }
        ?>
        document.getElementById('container-down').style.width = (document.documentElement.clientWidth - (contentHeroContainerPaddingLeft * 2)) + 'px';
    }
    // Agregar el listener al evento resize
    window.addEventListener('resize', adjustMargin);
    addEventListener('DOMContentLoaded', function() {


        // Ajustar el margen inicialmente
        adjustMargin();
    });
</script>
<div id="video-content" class="dji-0010-1-wrapper">
    <?php
    if ($page != 'home') {
    ?>
        <img class="dji-0010-1-icon" alt="" src="<?php echo $rootUrl; ?>/public/img/<?php echo $pages[$page]['image']; ?>" />
    <?php
    } else {
    ?>

        <video id="hero-video" class="dji-0010-1-icon" preload="yes" loop width="100%" height="auto" autoplay loop muted playsinline src="<?php echo $rootUrl; ?>/public/img/video1.mov">
            <!-- <source src="<?php echo $rootUrl; ?>/public/img/video-hero.mp4" type="video/mp4"> -->
            <!-- Fuente para resoluciones más bajas -->
            <source src="<?php echo $rootUrl; ?>/public/img/video-hero-S.mp4" type="video/mp4" media="screen and (max-width: 800px)">

            <!-- Fuente para resoluciones medias -->
            <source src="<?php echo $rootUrl; ?>/public/img/video-hero-M.mp4" type="video/mp4" media="screen and (min-width: 1280px) and (max-width: 1200px)">

            <!-- Fuente para resoluciones más altas -->
            <source src="<?php echo $rootUrl; ?>/public/img/video-hero-L.mp4" type="video/mp4" media="screen and (min-width: 1640px)">
            <img class="dji-0010-1-icon" alt="" src="<?php echo $rootUrl; ?>/public/<?php echo $pages[$page]['image']; ?>" />
        </video>
    <?php
    }
    ?>
    <div id="content-hero-container" class="content-hero-container">

        <div id="hero-content" class="hero-content">
            <h1 class=" title-hero animate__animated animate__slideInRight animate__faster">
                <?php echo $pages[$page]['title']; ?>
            </h1>
            <h2 class="subtitle-hero animate__animated animate__slideInRight">
                <?php echo $pages[$page]['subtitle']; ?>
            </h2>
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

                </div>
            <?php } ?>
            <div id="container-down" class="container-down">
                <div class="field-down">
                    <div class="mouse-down"></div>
                </div>
            </div>
        </div>
    </div>
</div>