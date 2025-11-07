<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('src-file');
        fileInput.addEventListener('change', function() {
            const fileName = this.files[0].name;
            const allowedExtensions = ['doc', 'docx', 'jpg', 'pdf'];
            const extension = fileName.split('.').pop().toLowerCase();
            if (allowedExtensions.indexOf(extension) === -1) {
                this.value = 'Adjuntar CV';
            } else {
                updateFileSelectText(fileName);
            }
        });

        function updateFileSelectText(fileName) {
            const fileSelect = document.getElementById('src-file');

            // Verifica si el elemento existe antes de intentar actualizar el contenido
            if (fileSelect) {
                // Modifica el valor del contenido del pseudo-elemento ::before
                fileSelect.style.setProperty('--file-select-text', `"${fileName}"`);
            }
        }

        fileInput.addEventListener('change', function() {
            const fileName = this.files[0].name;

            const allowedExtensions = ['doc', 'docx', 'jpg', 'pdf'];
            const extension = fileName.split('.').pop().toLowerCase();

            if (allowedExtensions.indexOf(extension) === -1) {
                alert('Solo se permiten archivos con extensión doc, docx, jpg o pdf.');
                this.value = '';
            } else {
                updateFileSelectText(fileName);
            }
        });
    });
</script>
<div class="hero-main-container">
    <?php
    include './components/hero.php';
    ?>

</div>
<div class="content">

    <section class="t-form">

        <form id="form-personal" style="margin-top: 60px;" enctype="multipart/form-data">
            <div class="form-row">
                <input name="nombre" id="personal-name" class="form-input" type="text" placeholder="* <?php echo $ls['name']; ?>" />
                <input name="apellido" id="personal-lastname" class="form-input" type="text" placeholder="* <?php echo $ls['last_name']; ?>" />
            </div>
            <div class="error-row">
                <div id="personal-name-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="personal-lastname-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="direccion" id="personal-address" class="form-input" type="text" placeholder="* <?php echo $ls['address']; ?>" />
                <input name="cp" id="personal-postal-code" class="form-input" type="text" placeholder="* <?php echo $ls['postal_code']; ?>" />
            </div>
            <div class="error-row">
                <div id="personal-address-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="personal-postal-code-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="ciudad" id="personal-location" class="form-input" type="text" placeholder="* <?php echo $ls['location']; ?>" />
                <input name="provincia" id="personal-province" class="form-input" type="text" placeholder="* <?php echo $ls['province']; ?>" />
            </div>
            <div class="error-row">
                <div id="personal-location-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="personal-province-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <div class="form-row">
                <input name="email" id="personal-email" class="form-input" type="text" placeholder="* <?php echo $ls['email']; ?>" />
                <img src="<?php echo $rootUrl; ?>/public/img/file.svg" class="file-icon" alt="cv-file" />
                <input name="cv" id="src-file" class="file-select" type="file" />
            </div>
            <div class="error-row">
                <div id="personal-email-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
                <div id="src-file-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>
            <h3 class="form-title">
                <?php echo $ls['interest_areas']; ?>
            </h3>
            <section id="products" class="t-route-list">
                <?php
                foreach ($rrhhReasons as $key => $cat) {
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
            <div class="form-row text-area-row">
                <textarea name="mensaje" id="personal-message" class="form-textarea" placeholder="* <?php echo $ls['message']; ?>" /></textarea>
            </div>
            <div class="error-row">
                <div id="personal-message-error" class="error_form hide"><?php echo $ls['field_required']; ?></div>
            </div>

            <div class="form-button-row">
                <div class="form-button" onclick="validarFormularioPersonal()">
                    <div class="t-step"><?php echo $ls['send']; ?></div>
                </div>
            </div>
</div>



</form>

</section>

<?php
include('./components/modal.php')
?>
</div>