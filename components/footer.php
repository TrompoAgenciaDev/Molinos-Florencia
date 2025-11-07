<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/footer.css">
<footer class="footer">
    <div class="footer-content">
        <div class="footer-logo-container">
            <img class="footer-logo logo-desktop" width="200" alt="" src="<?php echo $rootUrl; ?>/public/img/logo.svg" />
            <img class="footer-logo logo-mobile" alt="" src="<?php echo $rootUrl; ?>/public/img/logo-white.svg" />
            <div class="menu-languages desktop" style="margin-top: 20px">
                <!-- <span class="languages-title"><?php echo $ls['language']; ?>: </span> -->
                <img class="icon-flag" data-lang="es" alt="Español" src="<?php echo $rootUrl; ?>/public/img/lang-es-icon.svg" />
                <img class="icon-flag" data-lang="en" alt="English" src="<?php echo $rootUrl; ?>/public/img/lang-en-icon.svg" />
                <img class="icon-flag" data-lang="pt" alt="Português" src="<?php echo $rootUrl; ?>/public/img/lang-pt-icon.svg" />
            </div>
        </div>
        <?php
        foreach ($footerItems as $key => $value) {
        ?>
            <div class="footer-column">
                <h3 class="footer-title"><?php echo $key; ?></h3>
                <ul class="footer-menu-ul">
                    <?php
                    foreach ($footerItems[$key] as $subkey => $subvalue) {
                        echo '<li class="footer-menu-li">';
                        echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '">' . $subvalue['title'] . '</a>';
                        echo '</li>';
                        /*                         if ($key == 'El Molino' && $subvalue['title'] == 'Quienes somos') {
                            echo '<li class="footer-menu-li">';
                            echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '"><img class="icon-socialmedia" alt="" src="' . $rootUrl . '/public/img/icon-twitter.svg" /></a>';
                            echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '"><img class="icon-socialmedia" alt="" src="' . $rootUrl . '/public/img/icon-facebook.svg" /></a>';
                            echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '"><img class="icon-socialmedia" alt="" src="' . $rootUrl . '/public/img/icon-instagram.svg" /></a>';
                            echo '</li>';
                        } */
                    }
                    ?>
                </ul>
            </div>
        <?php
        }
        ?>
        <div class="social-mobile">
            <div class="menu-languages">
                <!--  <span class="languages-title"><?php echo $ls['language']; ?>: </span> -->
                <img class="icon-flag" data-lang="es" alt="Español" src="<?php echo $rootUrl; ?>/public/img/lang-es-icon.svg" />
                <img class="icon-flag" data-lang="en" alt="English" src="<?php echo $rootUrl; ?>/public/img/lang-en-icon.svg" />
                <img class="icon-flag" data-lang="pt" alt="Português" src="<?php echo $rootUrl; ?>/public/img/lang-pt-icon.svg" />
            </div>
            <?php

            /*      echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '"><img class="icon-socialmedia" alt="" src="' . $rootUrl . '/public/img/icon-twitter.svg" /></a>';
            echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '"><img class="icon-socialmedia" alt="" src="' . $rootUrl . '/public/img/icon-facebook.svg" /></a>';
            echo '<a class="footer-menu-a" href="' . $rootUrl . '/' . $subvalue['url']  . '"><img class="icon-socialmedia" alt="" src="' . $rootUrl . '/public/img/icon-instagram.svg" /></a>';
 */

            ?>
        </div>
    </div>
</footer>