<div>

    <div class="filter-group-container">
        <div class="expandable-filter">
            <div class="button-toggle-fitlter" onclick="toggleFilter();">
                <div id="filter-symbol" class="filter-symbol">
                    <img id="filter-symbol-img" class="filter-symbol-img " src="<?php echo $rootUrl; ?>/public/img/right-arrow.svg" />
                </div>
            </div>
            <div class="filter-expand-text">
                <?php echo $ls['flours_kinds']; ?>
            </div>
        </div>


        <div id="pills-container" class="filter-pills-container">
            <?php foreach ($categories as $f) { ?>
                <div class="filter-pill-container" onclick="togglePill(this, '<?php echo $f['classText']; ?>');">
                    <div class="filter-pill-label"><?php echo $f['label']; ?></div>
                </div>
            <?php } ?>
        </div>
    </div>

</div>