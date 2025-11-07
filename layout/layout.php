<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Solo inicia la sesión si no está ya iniciada
}

// Asegúrate de que $userLanguage esté disponible
global $userLanguage;
if (!isset($userLanguage)) {
    $userLanguage = isset($_SESSION['userLanguage']) ? $_SESSION['userLanguage'] : 'es'; // Idioma predeterminado si no está configurado
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <link rel="alternate" hreflang="es" href="https://molinosflorencia.com.ar/?lang=es" />
    <link rel="alternate" hreflang="en" href="https://molinosflorencia.com.ar/?lang=en" />
    <link rel="alternate" hreflang="pt" href="https://molinosflorencia.com.ar/?lang=pt" />
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5PHXL983');
    </script>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo $rootUrl; ?>/global.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;900&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="icon" type="image/svg+xml" href="/public/img/favicon.svg">
    <link rel="icon" type="image/png" href="/public/img/favicon.png">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-L7TL2DQSH5"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-L7TL2DQSH5');
    </script>

</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5PHXL983" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager -->

    <?php include('./components/header.php'); ?>
    <?php include('./components/menu.php'); ?>
    <div class="container">
        <?php
        include('./pages/' . $page . '.php');
        ?>
    </div>
    <a href="https://api.whatsapp.com/send?phone=+5493385443218&text=Hola!%20Quisiera%20hacer%20una%20consulta" target="_blank">
        <div class="ellipse-div">
            <img class="whatsapp-1-icon" alt="" src="<?php echo $rootUrl; ?>/public/img/whatsapp-1.svg">
        </div>
    </a>
    <?php include './components/footer.php'; ?>

    <script src="<?php echo $rootUrl; ?>/global.js"></script>
</body>

</html>
