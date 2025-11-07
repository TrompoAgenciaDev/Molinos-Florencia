<link href="<?php echo $rootUrl; ?>/components/molinoCard.css" rel="stylesheet" />
<script>
    document.addEventListener('DOMContentLoaded', function() {
        (function() {
            var currentImageIndex = 0;
            var totalImages = <?php echo $sm['images']; ?>;
            var imageElement = document.getElementById('mol-card-img-<?php echo $i ?>');

            setInterval(function() {
                imageElement.classList.remove('fade-in-image');
                //imageElement.classList.add('createOpacity');

                // Forzar el reflow/repaint del navegador
                void imageElement.offsetWidth;
                currentImageIndex = (currentImageIndex + 1) % totalImages;
                var newImageSrc = '<?php echo $rootUrl; ?>/public/img/molino/<?php echo $i; ?>-' + currentImageIndex + '.jpg';
                imageElement.src = newImageSrc;
                imageElement.classList.add('fade-in-image');
                //imageElement.classList.add('removeOpacity');
            }, (3500 + (parseInt(<?php echo $i; ?>) * 100))); // Cambia la imagen cada 2 segundos
        })();
    });
</script>
<div class="mol-card-container ">
    <?php
    for ($j = 0; $j < 1 /* $sm['images'] */; $j++) {
    ?>
        <img id="mol-card-img-<?php echo $i ?>" class=" mol-card-img <?php echo (($i % 2 == 0) ? 'mol-firstorder mol-translate-first' : 'mol-secondorder mol-translate-second') ?>" src="<?php echo $rootUrl; ?>/public/img/molino/<?php echo $i . '-' . $j; ?>.jpg" />
    <?php
    }
    ?>

    <div class="mol-card <?php echo (($i % 2 == 0) ? 'mol-secondorder' : 'mol-firstorder') ?>">
        <div class="mol-card-border">
            <div class="mol-card-text"><?php echo $sm['text']; ?></div>
        </div>
    </div>
</div>