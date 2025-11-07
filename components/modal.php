<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/modal.css">
<div id="mail-modal" class="modal">
    <div class="modal__content"> <a href="#" class="modal__close">&times;</a>
        <div class="modal-container">

            <div class="modal-content">




                <div class="modal-icon-success">
                    <img src="<?php echo $rootUrl; ?>/public/img/success.svg" />
                </div>
                <div class="modal-content-separator"></div>
                <?php
                if ($page == 'cotizar') {
                ?>
                    <div class="modal-text modal-text-center"><span>
                            <?php echo $ls['receive_ok']; ?>
                            <br /></span>
                        <?php echo $ls['contact_soon']; ?>
                        <br /><br />
                        <a href="<?php echo $rootUrl; ?>" style="text-decoration: none">
                            <div class="modal-button-container">
                                <div class="modal-buttton-label"><?php echo $ls['go_home']; ?></div>
                            </div>
                        </a>
                    </div>
                <?php
                } else if ($page == 'contacto') {
                ?>
                    <div class="modal-text modal-text-center"><span><?php echo $ls['receive_ok']; ?><br /></span><?php echo $ls['contact_soon']; ?><br /><br />
                        <a href="<?php echo $rootUrl; ?>" style="text-decoration: none">
                            <div class="modal-button-container">
                                <div class="modal-buttton-label"><?php echo $ls['go_home']; ?></div>
                            </div>
                        </a>
                    </div>
                <?php
                } else if ($page == 'rrhh') {
                ?>
                    <div class="modal-text modal-text-center"><span><?php echo $ls['receive_ok']; ?><br /></span><?php echo $ls['contact_soon']; ?><br /><br />
                        <a href="<?php echo $rootUrl; ?>" style="text-decoration: none">
                            <div class="modal-button-container">
                                <div class="modal-buttton-label"><?php echo $ls['go_home']; ?></div>
                            </div>
                        </a>
                    </div>
                <?php
                } else if ($page == 'transportistas') {
                ?>
                    <!--                   <section class="modal-info-container">
                        <div class="modal-text">
                            <?php echo $ls['factory']; ?>
                            <br /><span>Planta Córdoba</span>
                        </div>
                        <div class="modal-text"><?php echo $ls['route']; ?><br /><span>Salta</span></div>
                        <div class="modal-text"><?php echo $ls['data']; ?><br /><span>Juan Perez<br />35151432567<br />mail@transportes.com</span></div>
                    </section> -->
                    <!--  <div class="modal-content-separator"></div> -->
                    <div class="modal-text modal-text-center"><span><?php echo $ls['receive_ok']; ?><br /></span><?php echo $ls['contact_soon']; ?></div>
                    <a href="<?php echo $rootUrl; ?>" style="text-decoration: none">
                        <div class="modal-button-container">
                            <div class="modal-buttton-label"><?php echo $ls['go_home']; ?></div>
                        </div>
                    </a>
                <?php
                }
                ?>


            </div>



        </div>

    </div>


</div>
</div>