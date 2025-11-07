<div class="hero-main-container">
    <?php
    include './components/hero.php';
    ?>

</div>
<div class="content">

    <section class="t-form">
        <h3 class="form-title">
            <?php echo $ls['contact_reason']; ?>:
        </h3>
        <section id="products" class="t-route-list">
            <?php
            foreach ($contactReasons as $key => $cat) {
            ?>
                <div id="reason<?php echo $cat['classText']; ?>" class="t-route-pill t-route-pill-flex" onclick="selectReason(['<?php echo $cat['classText']; ?>','<?php echo $cat['label']; ?>' ])">
                    <div class="t-route-pill-circle"></div>
                    <div class="t-route-pill-label"><?php echo $cat['label']; ?></div>
                </div>
            <?php
            }
            ?>
        </section>
        <div class="error-row">
            <div id="list-error" class="error_form hide"><?php echo $ls['at_least_one_required']; ?></div>
        </div>
        <form id="form-contacto" style="margin-top: 60px;">
            <div class="form-row">
                <input name="nombre" id="contact-name" class="form-input" type="text" placeholder="*  <?php echo $ls['name']; ?>" />
                <input name="apellido" id="contact-lastname" class="form-input" type="text" placeholder="*  <?php echo $ls['last_name']; ?>" />
            </div>
            <div class="error-row">
                <div id="contact-name-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="contact-lastname-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="email" id="contact-email" class="form-input" type="text" placeholder="*  <?php echo $ls['email']; ?>" />
            </div>
            <div class="error-row">
                <div id="contact-email-error" class="error_form hide"><?php echo $ls['email_error']; ?></div>
            </div>
            <div class="form-row text-area-row">
                <textarea name="mensaje" id="contact-message" class="form-textarea" placeholder="*  <?php echo $ls['message']; ?>"></textarea>
            </div>
            <div class="error-row">
                <div id="contact-message-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-button-row">
                <div class="form-button" onclick="validarFormularioContacto()">
                    <div class="t-step">
                        <?php echo $ls['send']; ?>
                    </div>
                </div>
            </div>

</div>

</form>

</section>

<?php
include('./components/modal.php')
?>
</div>