<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/header.css" />
<script>
    const products = <?php echo json_encode($products); ?>;

    function searchProductsMobile() {
        const searchInput = document.getElementById('searchInput').value.toLowerCase();
        const searchResults = document.getElementById('searchResults');
        searchResults.innerHTML = '';

        for (const category in products) {
            for (const product of products[category]) {
                const {
                    title,
                    subtitle,
                    description,
                    uses,
                    url
                } = product;

                if (
                    title.toLowerCase().includes(searchInput) ||
                    subtitle.toLowerCase().includes(searchInput) ||
                    description.toLowerCase().includes(searchInput) ||
                    uses.toLowerCase().includes(searchInput)
                ) {
                    const resultElement = document.createElement('div');
                    resultElement.innerHTML = `<a href="<?php echo $rootUrl; ?>/producto/${url}">${title} - ${subtitle}</a>`;
                    searchResults.appendChild(resultElement);
                }
                if (searchInput.length > 0) {
                    searchResults.style.display = 'block';
                } else {
                    searchResults.style.display = 'none';
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('searchInput').addEventListener('input', searchProductsMobile);
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        function updateResultsPosition() {
            const inputRect = searchInput.getBoundingClientRect();
            searchResults.style.left = `${inputRect.left}px`;
        }
        window.addEventListener('resize', updateResultsPosition);
        searchInput.addEventListener('input', updateResultsPosition);
        updateResultsPosition();
    });
</script>
<header id="header-container" class="header <?php echo $pages[$page]['header-background']; ?>">
    <div class="logo-container">
        <a href="<?php echo $rootUrl; ?>/">
            <img class="logo" alt="" src="<?php echo $rootUrl; ?>/public/img/logo<?php echo $pages[$page]['header-variant']; ?>.svg" />
        </a>
    </div>
    <div class="right-container">
        <div class="search-icon-container search-desktop">
            <img class="icon-search" alt="" src="<?php echo $rootUrl; ?>/public/img/search-icon<?php echo $pages[$page]['header-variant']; ?>.svg" /><input class="input<?php echo $pages[$page]['header-variant']; ?>" type="text" id="searchInput" placeholder="Buscar productos">
            <div id="searchResults" style="max-height: 200px; overflow-y: auto;"></div>
        </div>
        <a class="no-decoration" href="<?php echo $rootUrl; ?>/contacto">
            <div class="button-contact button-contact<?php echo $pages[$page]['header-variant']; ?>">
                <div class="ver-todos-los">
                    <?php echo $ls['contact']; ?>
                </div>

            </div>
        </a>
        <div class="menu-icon-container" onclick="toggleMenu()">
            <img class="menu-icon" alt="" src="<?php echo $rootUrl; ?>/public/img/menu-icon<?php echo $pages[$page]['header-variant']; ?>.svg" />
        </div>
    </div>
</header>