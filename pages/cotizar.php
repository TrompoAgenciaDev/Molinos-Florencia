<div class="hero-main-container">
    <?php
    include './components/hero.php';
    ?>

</div>
<div class="content">

    <div class="t-title-container">
        <div class="t-title">
            <?php echo $ls['quote_form']; ?>
        </div>
        <div class="t-separator"></div>
        <!-- <div class="t-subtitle">Aca podemos sumar un breve texto con algo importante a tener en cuenta.</div> -->
    </div>

    <section class="t-form">
        <form id="form-cotizar" class="form-container">
            <div class="form-row">
                <input name="nombre" id="name" class="form-input" type="text" placeholder="* <?php echo $ls['name']; ?>" />
                <input name="apellido" id="lastname" class="form-input" type="text" placeholder="* <?php echo $ls['last_name']; ?>" />

            </div>
            <div class="error-row">
                <div id="name-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="lastname-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="empresa" id="company" class="form-input" type="text" placeholder="* <?php echo $ls['company']; ?>" />
                <input name="cuit" id="cuit" class="form-input" type="text" placeholder="* <?php echo $ls['cuit']; ?>" />
            </div>
            <div class="error-row">
                <div id="company-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="cuit-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="email" id="email" class="form-input" type="email" placeholder="* <?php echo $ls['email']; ?>" />
                <input name="cp" id="cp" class="form-input" type="text" placeholder="* <?php echo $ls['cp']; ?>" />
            </div>
            <div class="error-row">
                <div id="email-error" class="error_form hide"><?php echo $ls['email_error']; ?></div>
                <div id="cp-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="ciudad" id="city" class="form-input" type="text" placeholder="* <?php echo $ls['location']; ?>" />
                <input name="provincia" id="state" class="form-input" type="text" placeholder="* <?php echo $ls['province']; ?>" />
            </div>
            <div class="error-row">
                <div id="city-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="state-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="telefono" id="phone" class="form-input" type="number" placeholder="* <?php echo $ls['phone']; ?>" />
                <input name="celular" id="mobile" class="form-input" type="number" placeholder="* <?php echo $ls['mobile']; ?>" />
            </div>
            <div class="error-row">
                <div id="phone-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="mobile-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <h3 class="form-title"><?php echo $ls['products']; ?></h3>
            <section id="products" class="t-route-list">
                <?php
                foreach ($categories as $key => $cat) {
                ?>
                    <div id="product<?php echo $cat['classText']; ?>" class="t-route-pill t-route-pill-flex" onclick="selectProduct(['<?php echo $cat['classText']; ?>','<?php echo $cat['label']; ?>' ])">
                        <div class="t-route-pill-circle"></div>
                        <div class="t-route-pill-label"><?php echo $cat['label']; ?></div>
                    </div>
                <?php
                }
                ?>

        </form>

    </section>
    <div class="error-row">
        <div id="list-error" class="error_form hide"><?php echo $ls['at_least_one_required']; ?></div>
    </div>
    </section>
    <div class="form-button" onclick="validarFormularioCotizar()">
        <div class="t-step"><?php echo $ls['send']; ?></div>
    </div>
    <?php
    include('./components/modal.php')
    ?>
</div>