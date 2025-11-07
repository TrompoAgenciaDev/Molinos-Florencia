<link rel="stylesheet" href="<?php echo $rootUrl; ?>/components/menu.css" />
<script>
    const prods = <?php echo json_encode($products); ?>;

    function searchProducts() {
        console.log("se ejecuta");
        const searchInput = document.getElementById('searchInputMobile').value.toLowerCase();
        console.log(document.getElementById('searchInputMobile').value.toLowerCase());
        const searchResults = document.getElementById('searchResultsMobile');
        searchResults.innerHTML = '';

        for (const category in prods) {
            for (const product of prods[category]) {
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
        document.getElementById('searchInputMobile').addEventListener('input', searchProducts);
        const searchInput = document.getElementById('searchInputMobile');
        const searchResults = document.getElementById('searchResultsMobile');

        function updateResultsPosition() {
            const inputRect = searchInput.getBoundingClientRect();
            searchResults.style.left = `${inputRect.left}px`;
        }
        window.addEventListener('resize', updateResultsPosition);
        searchInput.addEventListener('input', updateResultsPosition);
        updateResultsPosition();
    });
</script>
<section id="nav" class="menu-container animate__animated animate__slideInLeft hide-nav">
    <div class="close-icon-container" onClick="toggleMenu()">
        <img class="close-menu" alt="" src="<?php echo $rootUrl; ?>/public/img/close-icon.svg" />
    </div>
    <div class="nav-container">
        <div class="header-menu">
            <div class="logo-menu-container">
                <a href="<?php echo $rootUrl; ?>/">
                    <img class="logo-menu" alt="" src="<?php echo $rootUrl; ?>/public/img/logo-title-menu.svg" />
                </a>
            </div>
            <div class="search-icon-container search-mobile">
                <img class="icon-search" alt="" src="<?php echo $rootUrl; ?>/public/img/search-icon-white.svg" /><input class="input-white input-mobile" type="text" id="searchInputMobile" placeholder="Buscar productos">
                <div id="searchResultsMobile" style="max-height: 200px; overflow-y: auto;"></div>
            </div>
        </div>
        <hr class="separator" />
        <nav class="menu-nav">
            <ul class="menu-ul">
                <?php
                $i = 1;
                foreach ($menuItems as $key => $value) {
                    echo '<li class="menu-li animate__animated animate__slideInLeft delay' . $i . '"';
                    if ($i == 2) {
                        echo ' onclick="toggleProdMenu()" ';
                    }
                    echo '>';
                    echo '<a class="menu-a"';
                    if ($i != 2) {
                        echo ' href="' . $rootUrl . '/' . $value['url']  . '">';
                    } else {
                        echo '>';
                    }
                    echo   $value['title'] . '</a>';
                    echo '</li>';
                    if ($i == 2) {
                        echo '<div id="prod-menu" class="products-cat-menu hide">';
                        $c = 1;
                        foreach ($categories as $key => $cat) {
                            if ($c % 3 == 0) {
                                echo '<div class="products-cat-menu-col">';
                            }
                            echo '<li class="menu-li">';
                            echo '<a class="menu-a" href="' . $rootUrl . '\/categoria\/' . $cat['url'] . '">' . $cat['label'] . '</a>';
                            echo '</li>';
                            echo '</a>';
                            if ($c % 3 == 0) {
                                echo '</div>';
                            }
                        };
                        echo '</div>';
                    }
                    $i++;
                }
                ?>
            </ul>
        </nav>
        <div class="menu-languages">
            <span class="languages-title"><?php echo $ls['language']; ?>: </span>
            <img class="icon-flag" data-lang="es" alt="Español" src="<?php echo $rootUrl; ?>/public/img/lang-es-icon.svg" />
            <img class="icon-flag" data-lang="en" alt="English" src="<?php echo $rootUrl; ?>/public/img/lang-en-icon.svg" />
            <img class="icon-flag" data-lang="pt" alt="Português" src="<?php echo $rootUrl; ?>/public/img/lang-pt-icon.svg" />
        </div>
    </div>
    <div class="bg-logo-container">
        <div class="bg-logo-menu"><img class="logo-menu-img" alt="" src="<?php echo $rootUrl; ?>/public/img/logo.svg" /></div>
    </div>
</section>