<link rel="stylesheet" href="<?php echo $rootUrl; ?>/public/css/transportistas.css">
<div class="hero-main-container">
    <?php
    include './components/hero.php';
    ?>

</div>
<div class="content">

    <div class="t-title-container">
        <div class="t-title">
            <?php echo $ls['transport_form']; ?>
        </div>
        <div class="t-separator"></div>
        <!-- <div class="t-subtitle">Aca podemos sumar un breve texto con algo importante a tener en cuenta.</div> -->
    </div>

    <div class="info-container">
        <div class="t-step-group-container">
            <div class="t-step-container">
                <div class="t-step">
                    1. <?php echo $ls['select_factory']; ?>
                </div>
            </div>

        </div>

        <div class="t-locals-container">

            <div id="local1" class="t-local" onclick="selectLocal('1')">
                <img class="t-local-img" src="<?php echo $rootUrl; ?>/public/img/transportistas/planta1.jpg" />
                <div class="t-localinfo-container">
                    <div class="t-local-title">
                        <?php echo $ls['cba_plant']; ?>
                    </div>
                    <div class="t-local-separator"></div>
                    <div class="t-local-subtitle">Ruta 9 Sur Km 691</div>
                </div>

            </div>

            <div id="local2" class="t-local" onclick="selectLocal('2')">
                <img class=" t-local-img" src="<?php echo $rootUrl; ?>/public/img/transportistas/planta2.jpg" />
                <div class="t-localinfo-container">
                    <div class="t-local-title">
                        <?php echo $ls['laboulaye_plant']; ?>
                    </div>
                    <div class="t-local-separator"></div>
                    <div class="t-local-subtitle">25 de Mayo 275 - Laboulaye</div>
                </div>
            </div>

        </div>

        <div id='step2' class="t-step-group-container hide animate__animated animate__fadeIn">
            <div class="t-step-container">
                <div class="t-step">2.
                    <?php echo $ls['select_route']; ?>
                </div>
            </div>
            <section id="routes1" class="t-route-list hide  animate__animated animate__fadeIn">
                <?php
                foreach ($transportRoutes[0] as $key => $route) {
                ?>
                    <div id="route1<?php echo $key; ?>" class="t-route-pill" onclick="selectRoute1(['<?php echo $key; ?>','<?php echo $route; ?>' ])">
                        <div class="t-route-pill-circle"></div>
                        <div class="t-route-pill-label"><?php echo $route; ?></div>
                    </div>
                <?php
                }
                ?>
            </section>
            <section id="routes2" class="t-route-list hide  animate__animated animate__fadeIn">
                <?php
                foreach ($transportRoutes[1] as $key => $route) {
                ?>
                    <div id="route2<?php echo $key; ?>" class="t-route-pill" onclick="selectRoute2(['<?php echo $key; ?>','<?php echo $route; ?>' ])">
                        <div class="t-route-pill-circle"></div>
                        <div class="t-route-pill-label"><?php echo $route; ?></div>
                    </div>
                <?php
                }
                ?>
            </section>
            <div class="error-row">
                <div id="list-error" class="error_form hide"><?php echo $ls['at_least_one_required']; ?></div>
            </div>
            <section class="t-map-container">
                <img id="map1" class="t-local-mapimg hide  animate__animated animate__fadeIn" src="<?php echo $rootUrl; ?>/public/img/transportistas/map1.jpg" />
                <img id="map2" class="t-local-mapimg hide  animate__animated animate__fadeIn" src="<?php echo $rootUrl; ?>/public/img/transportistas/map2.jpg" />
            </section>
        </div>

        <div id="step3" class="t-step-group-container hide  animate__animated animate__fadeIn">
            <div class="t-step-container">
                <div class="t-step">3.
                    <?php echo $ls['personal_data']; ?>
                </div>
            </div>
            <section class="t-form">
                <form id="form-transportistas">
                    <div class="form-row">
                        <input name="nombre" id="nombre" class="form-input" type="text" placeholder="* <?php echo $ls['name']; ?>" />
                        <input name="apellido" id="apellido" class="form-input" type="text" placeholder="* <?php echo $ls['last_name']; ?>" />
                    </div>
                    <div class="error-row">
                        <div id="nombre-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                        <div id="apellido-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                    </div>
                    <div class="form-row">
                        <input name="telefono" id="telefono" class="form-input" type="text" placeholder="* <?php echo $ls['phone']; ?>" />
                        <input name="email" id="email" class="form-input" type="email" placeholder="* <?php echo $ls['email']; ?>" />
                    </div>
                    <div class="error-row">
                        <div id="telefono-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                        <div id="email-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                    </div>

                </form>
            </section>
            <div class="form-button" onclick="validarFormularioTransportistas()">
                <div class="t-step">
                    <?php echo $ls['send']; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    include('./components/modal.php')
    ?>
</div>